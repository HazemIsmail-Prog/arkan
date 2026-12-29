<?php

namespace App\Support;

/**
 * Spells a KD.Fils amount in English words for CPA's
 * "amount in words" line: 16150.675 -> "Sixteen Thousand One Hundred
 * Fifty Kuwaiti Dinar and 675 Fils".
 */
final class NumberToWords
{
    private const ONES = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen',
    ];

    private const TENS = [
        '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety',
    ];

    private const SCALES = ['', 'Thousand', 'Million', 'Billion', 'Trillion'];

    /**
     * Spell a fils integer as Kuwaiti Dinar and Fils words.
     */
    public static function fils(int $fils): string
    {
        if ($fils === 0) {
            return 'Zero Kuwaiti Dinar and 000 Fils';
        }

        $sign = $fils < 0 ? 'Minus ' : '';
        $absolute = abs($fils);

        $dinars = intdiv($absolute, 1000);
        $filsPart = $absolute % 1000;

        return $sign.self::spell($dinars).' Kuwaiti Dinar and '
            .str_pad((string) $filsPart, 3, '0', STR_PAD_LEFT).' Fils';
    }

    /**
     * Spell a KD.Fils decimal amount (for example "12.012").
     */
    public static function amount(mixed $amount): string
    {
        if ($amount === null || trim((string) $amount) === '') {
            return self::fils(0);
        }

        return self::fils((int) round(((float) $amount) * 1000));
    }

    private static function spell(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $words = [];
        $scale = 0;

        while ($number > 0) {
            $chunk = $number % 1000;

            if ($chunk !== 0) {
                $chunkWords = self::spellChunk($chunk);

                if (self::SCALES[$scale] !== '') {
                    $chunkWords .= ' '.self::SCALES[$scale];
                }

                array_unshift($words, $chunkWords);
            }

            $number = intdiv($number, 1000);
            $scale++;
        }

        return implode(' ', $words);
    }

    private static function spellChunk(int $chunk): string
    {
        $parts = [];

        $hundreds = intdiv($chunk, 100);
        $remainder = $chunk % 100;

        if ($hundreds > 0) {
            $parts[] = self::ONES[$hundreds].' Hundred';
        }

        if ($remainder >= 20) {
            $tens = intdiv($remainder, 10);
            $ones = $remainder % 10;

            $parts[] = self::TENS[$tens].($ones > 0 ? ' '.self::ONES[$ones] : '');
        } elseif ($remainder > 0) {
            $parts[] = self::ONES[$remainder];
        }

        return implode(' ', $parts);
    }
}
