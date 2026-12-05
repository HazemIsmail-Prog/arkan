<?php

namespace App\Support;

/**
 * Builds the full document number used by generated PDF filenames:
 *
 *   TR/ARKAN-BP1/UP/2026/001
 *   TR/ARKAN-BP1/UP/2026/001-Rev-01
 *
 * The stored number stays a plain sequence; the full number and revision
 * suffix are only used when naming generated files.
 */
final class SubmittalNumber
{
    /**
     * Build a base number (without revision) for the given sequence.
     */
    public static function base(string $prefix, int $sequence, ?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        return sprintf(
            '%s/%s/%s/%d/%s',
            strtoupper($prefix),
            config('submittal-numbering.project_code', 'ARKAN-BP1'),
            config('submittal-numbering.location_code', 'UP'),
            $year,
            self::sequenceLabel($sequence)
        );
    }

    /**
     * Number with the revision suffix when it is not "00".
     */
    public static function display(?string $number, ?string $revision): string
    {
        $number = (string) $number;
        $revision = (string) ($revision ?? '00');

        if ($number === '' || $revision === '' || $revision === '00') {
            return $number;
        }

        return $number.'-'.config('submittal-numbering.revision_prefix', 'Rev').'-'.$revision;
    }

    /**
     * Extract the sequence from a new-format or legacy number.
     */
    public static function sequence(?string $number): int
    {
        $number = trim((string) $number);

        if ($number === '') {
            return 0;
        }

        if (preg_match('#/(\d+)(?:-Rev-\d+)?$#i', $number, $matches)) {
            return (int) $matches[1];
        }

        if (preg_match('/^\d+$/', $number)) {
            return (int) $number;
        }

        if (preg_match('/(\d+)(?:-Rev-\d+)?$/i', $number, $matches)) {
            return (int) $matches[1];
        }

        return 0;
    }

    /**
     * Full document number for display, using the same numbering as the
     * generated PDF filename (with revision suffix when not "00"):
     *
     *   TR/ARKAN-BP1/UP/2026/001
     *   TR/ARKAN-BP1/UP/2026/001-Rev-01
     */
    public static function formatted(?string $number, ?string $revision, string $prefix, ?int $year = null): string
    {
        return self::display(self::baseFor($number, $prefix, $year), $revision);
    }

    /**
     * Generated PDF filename.
     *
     * The stored number stays a plain sequence (for example "001"), but the
     * generated file is named with the full document number:
     *
     *   TR-ARKAN-BP1-UP-2026-001.pdf
     *   TR-ARKAN-BP1-UP-2026-001-Rev-01.pdf
     */
    public static function filename(?string $number, ?string $revision, string $prefix, ?int $year = null): string
    {
        return self::sanitizeFilename(self::formatted($number, $revision, $prefix, $year)).'.pdf';
    }

    /**
     * Revision-independent path stem used to find an existing generated file.
     */
    public static function filenameStem(?string $number, string $prefix, ?int $year = null): string
    {
        return self::sanitizeFilename(self::baseFor($number, $prefix, $year));
    }

    /**
     * Legacy generated filename stem (TYPE-006) used before the numbering change.
     */
    public static function legacyFilenameStem(?string $number, string $prefix): string
    {
        $sequence = self::sequence($number);

        return self::sanitizeFilename(
            $prefix.'-'.($sequence > 0 ? self::sequenceLabel($sequence) : trim((string) $number))
        );
    }

    private static function baseFor(?string $number, string $prefix, ?int $year): string
    {
        $number = trim((string) $number);

        if (str_contains($number, '/')) {
            return $number;
        }

        $sequence = self::sequence($number);

        return $sequence > 0
            ? self::base($prefix, $sequence, $year)
            : $number;
    }

    private static function sanitizeFilename(string $value): string
    {
        $value = preg_replace('/[^A-Za-z0-9._-]+/', '-', trim($value)) ?? '';

        return trim($value, '-_.') ?: '000';
    }

    private static function sequenceLabel(int $sequence): string
    {
        return str_pad(
            (string) $sequence,
            (int) config('submittal-numbering.sequence_padding', 3),
            '0',
            STR_PAD_LEFT
        );
    }
}
