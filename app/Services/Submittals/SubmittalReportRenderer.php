<?php

namespace App\Services\Submittals;

use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use TCPDF;

/**
 * Renders the submittal listing view (active type, filters and sort) as a
 * standalone PDF report.
 *
 * This is separate from TemplatePdfRenderer: a report is a tabular list, not a
 * single record filled into a baked form template.
 */
final class SubmittalReportRenderer
{
    public function __construct(
        private readonly SubmittalListing $listing,
        private readonly SubmittalSchema $schema,
    ) {}

    /**
     * @return array{contents: string, filename: string}
     */
    public function render(Request $request, SubmittalDefinition $definition): array
    {
        $records = $this->records($request, $definition);
        $filters = $this->listing->filterSummary($request, $definition);

        return [
            'contents' => $this->buildPdf($request, $definition, $records, $filters),
            'filename' => $this->filename($definition),
        ];
    }

    /**
     * Records that will appear in the report, using the same filters and sort
     * as the listing.
     *
     * @return Collection<int, Model>
     */
    public function records(Request $request, SubmittalDefinition $definition): Collection
    {
        return $this->listing->filteredQuery($request, $definition)
            ->with(['creator.company', 'actioner.company'])
            ->get();
    }

    /**
     * @param  Collection<int, Model>  $records
     * @param  array<int, array{label: string, value: string}>  $filters
     */
    private function buildPdf(
        Request $request,
        SubmittalDefinition $definition,
        Collection $records,
        array $filters
    ): string {
        $title = sprintf('%s %s', $definition->label, __('Submittals Report'));
        $generated = __('Generated').': '.now()->format('d-m-Y H:i');

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        $pdf->SetCreator(config('app.name'));
        $pdf->SetAuthor((string) ($request->user()?->name ?? config('app.name')));
        $pdf->SetTitle($title);
        $pdf->SetSubject($definition->label);
        $pdf->SetMargins(12, 28, 12);
        $pdf->SetHeaderMargin(8);
        $pdf->SetFooterMargin(10);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(true);
        $pdf->setHeaderFont(['helvetica', 'B', 12]);
        $pdf->setFooterFont(['helvetica', '', 8]);
        $pdf->setHeaderData('', 0, $title, $generated);
        $pdf->SetFont('helvetica', '', 9);
        $pdf->AddPage();

        $pdf->writeHTML(
            $this->buildHtml($definition, $records, $filters),
            true,
            false,
            true,
            false,
            ''
        );

        return $pdf->Output('', 'S');
    }

    /**
     * @param  Collection<int, Model>  $records
     * @param  array<int, array{label: string, value: string}>  $filters
     */
    private function buildHtml(
        SubmittalDefinition $definition,
        Collection $records,
        array $filters
    ): string {
        $actionable = $definition->isActionable();

        $columns = [
            ['key' => 'number', 'label' => __('Number'), 'width' => '9%'],
            ['key' => 'revision', 'label' => __('Revision'), 'width' => '8%'],
            ['key' => 'date', 'label' => __('Date'), 'width' => '10%'],
            ['key' => 'description', 'label' => __('Description'), 'width' => $actionable ? '32%' : '38%'],
            ['key' => 'creator', 'label' => __('Created By'), 'width' => $actionable ? '20%' : '35%'],
        ];

        if ($actionable) {
            $columns[] = ['key' => 'actioner', 'label' => __('Actioned By'), 'width' => '21%'];
        }

        $filterText = collect($filters)
            ->map(fn (array $row): string => sprintf(
                '<span><strong>%s:</strong> %s</span>',
                e($row['label']),
                e($row['value'])
            ))
            ->implode(' &nbsp;|&nbsp; ');

        $html = '<div style="font-size:8.5pt;color:#3f3f46;">';
        $html .= '<p style="margin:0 0 2mm 0;"><strong>'.e(__('Records')).':</strong> '
            .$records->count().'</p>';
        $html .= '<p style="margin:0 0 4mm 0;">'.$filterText.'</p>';
        $html .= '</div>';

        $html .= '<table width="100%" border="1" cellpadding="4" cellspacing="0" '
            .'style="border-color:#d4d4d8;font-size:8pt;">';
        $html .= '<thead><tr style="background-color:#f4f4f5;color:#18181b;font-weight:bold;">';

        foreach ($columns as $column) {
            $html .= '<th width="'.$column['width'].'" '
                .'style="width:'.$column['width'].';text-align:left;">'
                .e($column['label']).'</th>';
        }

        $html .= '</tr></thead><tbody>';

        if ($records->isEmpty()) {
            $html .= '<tr><td colspan="'.count($columns).'" style="text-align:center;color:#71717a;">'
                .e(__('No records found for the selected filters.')).'</td></tr>';
        }

        foreach ($records as $record) {
            $html .= '<tr>';

            foreach ($columns as $column) {
                $html .= '<td width="'.$column['width'].'" '
                    .'style="width:'.$column['width'].';vertical-align:top;">'
                    .$this->cellValue($column['key'], $definition, $record)
                    .'</td>';
            }

            $html .= '</tr>';
        }

        $html .= '</tbody></table>';

        return $html;
    }

    private function cellValue(string $key, SubmittalDefinition $definition, Model $record): string
    {
        return match ($key) {
            'number' => e((string) data_get($record, $definition->numberField)),
            'revision' => e((string) $record->revision),
            'date' => e($this->date($record->date)),
            'description' => $this->text($record->description),
            'creator' => $this->person($record->creator, $record->created_at),
            'actioner' => $this->actionerCell($definition, $record),
            default => '',
        };
    }

    /**
     * Actioned By cell: the actioner identity, with the approval status
     * printed below it for actionable types.
     */
    private function actionerCell(SubmittalDefinition $definition, Model $record): string
    {
        $html = $this->person($record->actioner, $record->actioned_at);

        return $definition->isActionable()
            ? $html.'<br>'.$this->status($definition, $record)
            : $html;
    }

    /**
     * Approval/outcome label shown below the actioner: the schema approval
     * option label when the record carries one, otherwise the plain
     * actioned/pending state for types without an approval choice.
     */
    public function statusLabel(SubmittalDefinition $definition, Model $record): string
    {
        $field = $definition->approvalField;
        $value = $field ? data_get($record, $field) : null;

        if (is_string($value) && trim($value) !== '') {
            $options = $this->schema->frontendSchema($definition->type)['options'][$field] ?? [];

            return $options[$value] ?? $value;
        }

        return $record->actioned_at ? __('Actioned') : __('Pending');
    }

    private function status(SubmittalDefinition $definition, Model $record): string
    {
        $field = $definition->approvalField;
        $value = $field ? data_get($record, $field) : null;

        if (is_string($value) && trim($value) !== '') {
            $color = str_contains($value, 'noted') || str_contains($value, 'resubmit') || str_contains($value, 'information')
                ? '#b45309'
                : (str_contains($value, 'not') ? '#b91c1c' : '#047857');

            return '<span style="color:'.$color.';font-weight:bold;">'.e($this->statusLabel($definition, $record)).'</span>';
        }

        return $record->actioned_at
            ? '<span style="color:#047857;font-weight:bold;">'.e(__('Actioned')).'</span>'
            : '<span style="color:#b91c1c;font-weight:bold;">'.e(__('Pending')).'</span>';
    }

    private function person(?Model $user, mixed $timestamp): string
    {
        if (! $user) {
            return '—';
        }

        $html = e((string) $user->name);

        $company = $user->relationLoaded('company') ? $user->company : null;

        if ($company?->name) {
            $html .= '<br><span style="font-size:7pt;color:#71717a;">'.e($company->name).'</span>';
        }

        if ($timestamp instanceof DateTimeInterface) {
            $html .= '<br><span style="font-size:7pt;color:#71717a;">'
                .$timestamp->format('d-m-Y H:i').'</span>';
        }

        return $html;
    }

    private function date(mixed $value): string
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('d-m-Y');
        }

        return is_string($value) && $value !== '' ? $value : '—';
    }

    private function text(mixed $value): string
    {
        if (! is_scalar($value) || trim((string) $value) === '') {
            return '—';
        }

        return nl2br(e((string) $value));
    }

    private function filename(SubmittalDefinition $definition): string
    {
        $filename = sprintf(
            '%s-Submittals-Report-%s.pdf',
            strtoupper($definition->prefix),
            now()->format('Y-m-d')
        );

        return preg_replace('/[^A-Za-z0-9._-]+/', '-', $filename);
    }
}
