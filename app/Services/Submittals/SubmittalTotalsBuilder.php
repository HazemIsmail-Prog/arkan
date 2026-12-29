<?php

namespace App\Services\Submittals;

use App\Support\NumberToWords;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;

/**
 * Computes schema-declared field totals (for example CPA's present
 * contract value, subtotal, 10% retention and net payment) from merged
 * template values. Amounts are single KD.Fils decimals (for example
 * 12.012); arithmetic is done in integer fils and results are written
 * back as decimal KD.Fils strings.
 */
final class SubmittalTotalsBuilder
{
    public function __construct(private readonly SubmittalSchema $schema) {}

    /**
     * @param  array<string, mixed>  $templateData
     * @return array<string, mixed>
     */
    public function apply(array $templateData, SubmittalDefinition $definition): array
    {
        // Legacy KD/Fils pair storage (pre-collapse CPA records): fold any
        // pair whose collapsed decimal is missing into the single field.
        foreach (array_keys($templateData) as $key) {
            if (! str_ends_with($key, '_kd')) {
                continue;
            }

            $base = substr($key, 0, -3);

            if (isset($templateData[$base]) && trim((string) $templateData[$base]) !== '') {
                continue;
            }

            $kd = $templateData[$key] ?? null;
            $fils = $templateData[$base.'_fils'] ?? null;

            if ($kd === null && $fils === null) {
                continue;
            }

            $templateData[$base] = $this->formatDecimal(
                (int) round(((float) ($kd ?? 0)) * 1000) + (int) round((float) ($fils ?? 0))
            );
        }

        $totals = $this->schema->pdfConfig($definition->type)['totals']
            ?? $this->schema->pdfConfig($definition->type)['pages'][0]['totals']
            ?? [];

        foreach ($totals as $key => $total) {
            $fils = match ($total['op'] ?? null) {
                'contract_value' => $this->contractValue($templateData, $total),
                'sum' => $this->sumFields($templateData, $total['fields'] ?? []),
                'percent_of' => $this->percentOf($templateData, $total),
                'certificate_total' => $this->certificateTotal($templateData),
                'subtract' => $this->amountFils($templateData, $total['from'] ?? '')
                    - $this->amountFils($templateData, $total['minus'] ?? ''),
                default => null,
            };

            if ($fils !== null) {
                $templateData[$key] = $this->formatDecimal($fils);
            }
        }

        // Amount in words follows the net payment automatically.
        if (array_key_exists('net_payment', $totals)) {
            $templateData['amount_in_words'] = NumberToWords::fils(
                $this->amountFils($templateData, 'net_payment')
            );
        }

        return $templateData;
    }

    /**
     * Signed sum of decimal KD amounts, returned in fils.
     *
     * @param  array<string, mixed>  $templateData
     * @param  array<string, mixed>  $total
     */
    private function contractValue(array $templateData, array $total): int
    {
        $sum = 0;

        foreach ($total['fields'] ?? [] as $index => $field) {
            $sign = $total['signs'][$index] ?? 1;
            $sum += $sign * $this->amountFils($templateData, $field);
        }

        return $sum;
    }

    /**
     * @param  array<string, mixed>  $templateData
     * @param  array<int, string>  $fields
     */
    private function sumFields(array $templateData, array $fields): int
    {
        $sum = 0;

        foreach ($fields as $field) {
            $sum += $this->amountFils($templateData, $field);
        }

        return $sum;
    }

    /**
     * @param  array<string, mixed>  $templateData
     * @param  array<string, mixed>  $total
     */
    private function percentOf(array $templateData, array $total): int
    {
        $base = $this->amountFils($templateData, $total['of'] ?? 'sub_total');
        $percent = (float) ($total['percent'] ?? 0);

        return (int) round($base * $percent / 100);
    }

    /**
     * Certificate total: subtotal, less retention (entered when given,
     * otherwise the computed 10%), plus original advance, less advance
     * repayment, plus balance to be repaid, plus bank-guarantee release,
     * plus additions/omissions.
     *
     * @param  array<string, mixed>  $templateData
     */
    private function certificateTotal(array $templateData): int
    {
        $retentionEntered = $this->amountFils($templateData, 'retention');
        $retention = $retentionEntered !== 0
            ? $retentionEntered
            : $this->amountFils($templateData, 'retention_computed');

        return $this->amountFils($templateData, 'sub_total')
            - $retention
            + $this->amountFils($templateData, 'original_advance')
            - $this->amountFils($templateData, 'advance_repayment')
            + $this->amountFils($templateData, 'balance_repaid')
            + $this->amountFils($templateData, 'bank_guarantee_release')
            + $this->amountFils($templateData, 'additions_omissions');
    }

    /**
     * A stored KD.Fils decimal as fils (12.012 -> 12012).
     *
     * @param  array<string, mixed>  $templateData
     */
    private function amountFils(array $templateData, string $field): int
    {
        $value = $templateData[$field] ?? null;

        if ($value === null || trim((string) $value) === '') {
            return 0;
        }

        return (int) round(((float) $value) * 1000);
    }

    /**
     * Fils back to a KD.Fils decimal string without float drift
     * (13500750 -> "13500.750", 16150675 -> "16150.675").
     */
    private function formatDecimal(int $fils): string
    {
        $sign = $fils < 0 ? '-' : '';
        $absolute = abs($fils);

        return $sign.intdiv($absolute, 1000).'.'.str_pad((string) ($absolute % 1000), 3, '0', STR_PAD_LEFT);
    }
}
