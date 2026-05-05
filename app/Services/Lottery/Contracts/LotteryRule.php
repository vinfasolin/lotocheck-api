<?php

namespace App\Services\Lottery\Contracts;

use App\DTOs\PrizeMatchData;
use App\Enums\LotteryTypeEnum;

interface LotteryRule
{
    public function type(): LotteryTypeEnum;

    public function label(): string;

    public function minNumbers(): int;

    public function maxNumbers(): int;

    public function minValue(): int;

    public function maxValue(): int;

    /**
     * @return array<int, int>
     */
    public function prizeHits(): array;

    /**
     * @param array<int, string> $numbers
     */
    public function validateNumbers(array $numbers): void;

    /**
     * @param array<int, string> $playedNumbers
     * @param array<int, string> $drawnNumbers
     */
    public function compare(array $playedNumbers, array $drawnNumbers): PrizeMatchData;
}
