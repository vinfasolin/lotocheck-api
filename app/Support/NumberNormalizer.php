<?php

namespace App\Support;

class NumberNormalizer
{
    /**
     * @param array<int, int|string> $numbers
     * @return array<int, string>
     */
    public static function normalizeList(array $numbers): array
    {
        $normalized = array_map(fn ($number) => self::normalize($number), $numbers);
        $normalized = array_values(array_unique($normalized));

        usort($normalized, fn (string $a, string $b) => (int) $a <=> (int) $b);

        return $normalized;
    }

    public static function normalize(int|string $number): string
    {
        $onlyDigits = preg_replace('/\D+/', '', (string) $number) ?: '0';

        return str_pad((string) ((int) $onlyDigits), 2, '0', STR_PAD_LEFT);
    }
}
