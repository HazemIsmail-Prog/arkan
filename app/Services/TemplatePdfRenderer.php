<?php

namespace App\Services;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Tcpdf\Fpdi;

/**
 * Renders any registered submittal document over its baked AcroForm template.
 *
 * Geometry, field-to-attribute mapping, checkbox marks, comments and repeatable
 * rows are all declared in the type's *-template.php config file, so adding a
 * new form never requires another renderer class.
 */
class TemplatePdfRenderer
{
    /**
     * Render a flattened, filled document.
     *
     * @param  array{prefix: string, number_field: string, template_config: string}  $definition
     */
    public function render(array $definition, Model $model): string
    {
        $config = config($definition['template_config']);

        $model->loadMissing($definition['eager_load'] ?? []);

        // Layout data is shared by all rendering helpers, so build it once.
        // The geometry itself stays in the per-type *-template.php config.
        $data = [
            'fields' => [],
            'centered' => $config['centered'] ?? [],
            'small_font' => $config['small_font'] ?? [],
            'font_size' => $config['font_size'] ?? 9,
            'small_font_size' => $config['small_font_size'] ?? 8,
            'marks' => [],
            'comments' => $config['comments'] ?? null,
            'rows' => [],
        ];

        foreach ($config['field_groups'] ?? [] as $group) {
            $data['fields'] = array_merge($data['fields'], $config[$group] ?? []);
        }

        foreach ($config['marks'] ?? [] as $mark) {
            foreach ($config[$mark['boxes']] ?? [] as $key => $box) {
                $data['marks'][$key] = $box;
            }
        }

        if (! empty($config['rows'])) {
            $data['rows'] = $this->buildRows($config, $model);
        }

        $pdf = new SubmittalFpdi('P', 'pt', 'A4');
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->setCellPaddings(1.5, 0, 1.5, 0);

        $pdf->AddPage();

        $pdf->setSourceFile($config['template']);
        $pageId = $pdf->importPage(1, '/MediaBox');
        $templateSize = $pdf->getTemplateSize($pageId);
        $pdf->useImportedPage(
            $pageId,
            0,
            0,
            $templateSize['width'],
            $templateSize['height']
        );

        $pdf->SetTextColor(0, 0, 0);

        $this->drawFields($pdf, $data, $config['value_map'] ?? [], $model);

        foreach ($data['rows'] as $row) {
            $this->drawCell(
                $pdf,
                $row['x'],
                $row['y'],
                $row['w'],
                $row['h'],
                $row['value'],
                $row['font_size'],
                $row['align']
            );
        }

        foreach ($config['marks'] ?? [] as $mark) {
            $this->drawMark(
                $pdf,
                $data['marks'],
                data_get($model, $mark['attribute']),
                (bool) ($mark['multiple'] ?? false)
            );
        }

        if (! empty($config['comments_attribute']) && $data['comments']) {
            $this->drawComments($pdf, $data['comments'], $model->{$config['comments_attribute']});
        }

        foreach ($config['images'] ?? [] as $image) {
            $this->drawImage($pdf, $image, $model);
        }

        return $pdf->Output('', 'S');
    }

    /**
     * Safe download name derived from the type prefix, number and revision.
     *
     * @param  array{prefix: string, number_field: string}  $definition
     */
    public static function filename(array $definition, Model $model): string
    {
        $number = self::sanitizeFilenamePart(data_get($model, $definition['number_field']), '000');
        $revision = self::sanitizeFilenamePart($model->revision, '0');

        return "{$definition['prefix']}-{$number}-Rev-{$revision}.pdf";
    }

    private function drawFields(Fpdi $pdf, array $data, array $valueMap, Model $model): void
    {
        foreach ($data['fields'] as $key => $box) {
            if (! array_key_exists($key, $valueMap)) {
                continue;
            }

            $fontSize = in_array($key, $data['small_font'], true)
                ? (float) $data['small_font_size']
                : (float) $data['font_size'];

            $this->drawCell(
                $pdf,
                $box['x'],
                $box['y'],
                $box['w'],
                $box['h'],
                $this->resolveValue($model, $valueMap[$key]),
                $fontSize,
                in_array($key, $data['centered'], true) ? 'C' : 'L',
                (bool) ($box['fill'] ?? false)
            );
        }
    }

    /**
     * Resolve a config value source: either an attribute name or
     * [attribute, 'd'|'m'|'Y'] for a split date component.
     */
    private function resolveValue(Model $model, mixed $source): mixed
    {
        if (is_array($source)) {
            [$attribute, $part] = $source;
            [$day, $month, $year] = $this->dateParts(data_get($model, $attribute));

            return match ($part) {
                'd' => $day,
                'm' => $month,
                default => $year,
            };
        }

        return data_get($model, $source);
    }

    /**
     * Flatten the repeatable rows into cells using the row geometry declared
     * in the type's template config.
     */
    private function buildRows(array $config, Model $model): array
    {
        $rows = $config['rows'];
        $items = $model->{$rows['relation']};
        $items = $items->sortBy('sort_order')->take($rows['max'])->values();

        $options = $config[$rows['options']] ?? [];
        $centered = $rows['centered'] ?? [];
        $cells = [];

        foreach ($config[$rows['y']] as $index => $y) {
            if (! isset($items[$index])) {
                continue;
            }

            $item = $items[$index];

            foreach ($config[$rows['columns']] as $key => $column) {
                $value = data_get($item, $key);
                $align = in_array($key, $centered, true) ? 'C' : 'L';

                if (array_key_exists($key, $options)) {
                    // Codes only (SD, 1, A, ...); the label map is for reference.
                    $value = $this->normalizeCode($value, $options[$key]);
                    $align = 'C';
                }

                $cells[] = [
                    'x' => $column['x'],
                    'y' => $y,
                    'w' => $column['w'],
                    'h' => $config[$rows['height']],
                    'value' => $value,
                    'font_size' => (float) ($rows['font_size'] ?? 8),
                    'align' => $align,
                ];
            }
        }

        return $cells;
    }

    /**
     * Draw a mark in every matching checkbox (supports multi-select arrays).
     */
    private function drawMark(Fpdi $pdf, array $boxes, mixed $value, bool $multiple = false): void
    {
        if ($multiple) {
            foreach ((array) $value as $item) {
                $this->drawMark($pdf, $boxes, $item);
            }

            return;
        }

        $key = trim((string) $value);

        if ($key === '' || ! isset($boxes[$key])) {
            return;
        }

        $box = $boxes[$key];

        $pdf->SetFont('helvetica', 'B', 9);
        $pdf->MultiCell(
            $box['w'],
            $box['h'],
            'X',
            0,
            'C',
            false,
            1,
            $box['x'],
            $box['y'],
            true,
            0,
            false,
            true,
            $box['h'],
            'M',
            true
        );
    }

    private function drawComments(Fpdi $pdf, array $comments, mixed $value): void
    {
        $text = trim((string) $value);

        if ($text === '') {
            return;
        }

        [$x, $y, $w, $h] = array_values($comments);

        $pdf->SetFont('helvetica', '', 9);
        $pdf->MultiCell(
            $w - 4,
            $h - 4,
            $text,
            0,
            'L',
            false,
            1,
            $x + 2,
            $y + 2,
            true,
            0,
            false,
            true,
            $h - 4,
            'T',
            true
        );
    }

    /**
     * Draw a single value inside the given top-left-origin rectangle.
     */
    private function drawCell(
        Fpdi $pdf,
        float $x,
        float $y,
        float $w,
        float $h,
        mixed $value,
        float $fontSize = 8,
        string $align = 'L',
        bool $fill = false
    ): void {
        if ($value === null) {
            return;
        }

        $text = trim((string) $value);

        if ($text === '') {
            return;
        }

        if ($fill) {
            $pdf->SetFillColor(255, 255, 255);
        }

        $pdf->SetFont('helvetica', '', $fontSize);
        $pdf->MultiCell(
            $w,
            $h,
            $text,
            0,
            $align,
            $fill,
            1,
            $x,
            $y,
            true,
            0,
            false,
            true,
            $h,
            'M',
            true
        );
    }

    /**
     * Keep the stored code; accept a full label as input as a convenience only.
     */
    private function normalizeCode(mixed $value, array $options): string
    {
        if ($value === null) {
            return '';
        }

        $value = trim((string) $value);

        if ($value === '' || array_key_exists($value, $options)) {
            return $value;
        }

        foreach ($options as $code => $label) {
            if (strcasecmp(trim((string) $label), $value) === 0) {
                return (string) $code;
            }
        }

        return $value;
    }

    private function drawImage(Fpdi $pdf, array $image, Model $model): void
    {
        $path = trim((string) data_get($model, $image['attribute'] ?? ''));

        if ($path === '') {
            return;
        }

        $disk = $image['disk'] ?? 'public';
        $storage = Storage::disk($disk);

        if (! $storage->exists($path)) {
            return;
        }

        $absolutePath = $storage->path($path);

        if (! is_file($absolutePath)) {
            return;
        }

        $pdf->Image(
            $absolutePath,
            (float) $image['x'],
            (float) $image['y'],
            (float) ($image['w'] ?? 0),
            (float) ($image['h'] ?? 0),
            '',
            '',
            '',
            false,
            300,
            '',
            false,
            false,
            0,
            'CM'
        );
    }

    /**
     * @return array{0: string, 1: string, 2: string} d, m, Y
     */
    private function dateParts(mixed $date): array
    {
        if ($date instanceof DateTimeInterface) {
            return [$date->format('d'), $date->format('m'), $date->format('Y')];
        }

        $value = trim((string) $date);

        if ($value !== '' && preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})/', $value, $matches)) {
            return [
                str_pad($matches[3], 2, '0', STR_PAD_LEFT),
                str_pad($matches[2], 2, '0', STR_PAD_LEFT),
                $matches[1],
            ];
        }

        return ['', '', ''];
    }

    private static function sanitizeFilenamePart(mixed $value, string $fallback): string
    {
        $value = preg_replace('/[^A-Za-z0-9._-]+/', '-', trim((string) $value)) ?? '';

        return trim($value, '-_.') ?: $fallback;
    }
}
