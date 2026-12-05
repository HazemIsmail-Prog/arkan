<?php

namespace App\Services;

use App\Support\SubmittalDefinition;
use App\Support\SubmittalNumber;
use App\Support\SubmittalSchema;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Tcpdf\Fpdi;

/**
 * Renders any registered submittal document over its baked AcroForm template.
 *
 * Geometry, field-to-attribute mapping, checkbox marks, comments and repeatable
 * rows are all declared in the type's schema, so adding a new form never
 * requires another renderer class.
 */
class TemplatePdfRenderer
{
    /**
     * Render a flattened, filled document.
     */
    public function render(SubmittalDefinition $definition, Model $model): string
    {
        $config = app(SubmittalSchema::class)->pdfConfig($definition->type);

        $model->loadMissing($definition->eagerLoads());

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

        $this->drawFields($pdf, $data, $config['value_map'] ?? [], $model, $definition);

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
                $config[$mark['boxes']] ?? [],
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
     */
    public static function filename(SubmittalDefinition $definition, Model $model): string
    {
        $date = data_get($model, 'date');

        return SubmittalNumber::filename(
            data_get($model, $definition->numberField),
            $model->revision,
            $definition->prefix,
            $date instanceof DateTimeInterface ? (int) $date->format('Y') : null
        );
    }

    private function drawFields(Fpdi $pdf, array $data, array $valueMap, Model $model, SubmittalDefinition $definition): void
    {
        foreach ($data['fields'] as $key => $box) {
            if (! array_key_exists($key, $valueMap)) {
                continue;
            }

            $fontSize = in_array($key, $data['small_font'], true)
                ? (float) $data['small_font_size']
                : (float) $data['font_size'];

            $source = $valueMap[$key];
            $isNumber = $source === $definition->numberField;

            $this->drawCell(
                $pdf,
                $box['x'],
                $box['y'],
                $box['w'],
                $box['h'],
                $this->resolveValue($model, $source, $definition),
                $fontSize,
                in_array($key, $data['centered'], true) ? 'C' : 'L',
                (bool) ($box['fill'] ?? false),
                $isNumber
            );
        }
    }

    /**
     * Resolve a config value source: either an attribute name or
     * [attribute, 'd'|'m'|'Y'] for a split date component.
     *
     * The document number attribute is rendered with the full numbering used
     * by generated filenames (for example TR/ARKAN-BP1/UP/2026/001-Rev-01).
     */
    private function resolveValue(Model $model, mixed $source, SubmittalDefinition $definition): mixed
    {
        if ($source === $definition->numberField) {
            $date = data_get($model, 'date');

            return SubmittalNumber::formatted(
                data_get($model, $definition->numberField),
                data_get($model, 'revision'),
                $definition->prefix,
                $date instanceof DateTimeInterface ? (int) $date->format('Y') : null
            );
        }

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
        $items = data_get($model, $rows['relation']);
        $items = collect(is_array($items) ? $items : [])->sortBy('sort_order')->values();

        if (! empty($rows['blocks'])) {
            return collect($rows['blocks'])
                ->flatMap(fn (array $block): array => $this->buildRowBlock($config, $items, $rows, $block))
                ->all();
        }

        return $this->buildRowBlock($config, $items, $rows, $rows);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function buildRowBlock(array $config, Collection $items, array $rows, array $block): array
    {
        $groupField = $block['group_field'] ?? null;

        $blockItems = $groupField
            ? $items->where($groupField, $block['group'] ?? null)
            : $items;

        $blockItems = $blockItems->take($block['max'] ?? $rows['max'] ?? PHP_INT_MAX)->values();

        $options = $config[$block['options'] ?? $rows['options'] ?? ''] ?? [];
        $centered = $block['centered'] ?? $rows['centered'] ?? [];
        $cells = [];

        foreach ($config[$block['y'] ?? $rows['y']] as $index => $y) {
            if (! isset($blockItems[$index])) {
                continue;
            }

            $item = $blockItems[$index];

            foreach ($config[$block['columns'] ?? $rows['columns']] as $key => $column) {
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
                    'h' => $config[$block['height'] ?? $rows['height']],
                    'value' => $value,
                    'font_size' => (float) ($block['font_size'] ?? $rows['font_size'] ?? 8),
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
        bool $fill = false,
        bool $shrink = false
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

        if ($shrink) {
            // Long document numbers should stay on a single line inside their
            // box instead of wrapping or spilling into the template border.
            // Keep a little room for TCPDF's hyphen break calculations.
            $available = max(1.0, ($w - 3.0) * 0.9);
            $textWidth = $pdf->GetStringWidth($text);

            if ($textWidth > $available) {
                $fontSize = max(5.0, $fontSize * ($available / $textWidth));
                $pdf->SetFont('helvetica', '', $fontSize);
            }
        }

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
}
