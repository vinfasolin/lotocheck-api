<?php

namespace App\DTOs;

class PrizeMatchData
{
    /**
     * @param array<int, string> $hitNumbers
     */
    public function __construct(
        public readonly array $hitNumbers,
        public readonly int $hitsCount,
        public readonly bool $hasPrize,
        public readonly ?string $prizeLabel = null,
        public readonly ?float $prizeAmount = null,
    ) {
    }

    public function withPrize(?string $label, ?float $amount): self
    {
        return new self(
            hitNumbers: $this->hitNumbers,
            hitsCount: $this->hitsCount,
            hasPrize: $this->hasPrize,
            prizeLabel: $label,
            prizeAmount: $amount,
        );
    }
}
