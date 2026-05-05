<?php

namespace App\DTOs;

class GameComparisonData
{
    /**
     * @param array<int, string> $checkedNumbers
     * @param array<int, string> $drawnNumbers
     * @param array<int, string> $hitNumbers
     */
    public function __construct(
        public readonly array $checkedNumbers,
        public readonly array $drawnNumbers,
        public readonly array $hitNumbers,
        public readonly int $hitsCount,
        public readonly bool $hasPrize,
        public readonly bool $isMirror = false,
        public readonly ?string $prizeLabel = null,
        public readonly ?float $prizeAmount = null,
    ) {
    }
}
