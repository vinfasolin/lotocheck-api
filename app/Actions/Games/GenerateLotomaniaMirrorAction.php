<?php

namespace App\Actions\Games;

use App\Support\NumberNormalizer;

class GenerateLotomaniaMirrorAction
{
    /**
     * @param array<int, string> $numbers
     * @return array<int, string>
     */
    public function execute(array $numbers): array
    {
        $numbers = NumberNormalizer::normalizeList($numbers);
        $allNumbers = array_map(fn (int $number) => str_pad((string) $number, 2, '0', STR_PAD_LEFT), range(0, 99));

        return array_values(array_diff($allNumbers, $numbers));
    }
}
