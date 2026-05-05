<?php

namespace App\DTOs;

use Carbon\CarbonInterface;

class LotteryResultData
{
    /**
     * @param array<int, string> $numbers
     * @param array<int, array<string, mixed>> $prizes
     * @param array<string, mixed> $rawPayload
     */
    public function __construct(
        public readonly string $lotteryType,
        public readonly int $contestNumber,
        public readonly ?CarbonInterface $drawDate,
        public readonly array $numbers,
        public readonly array $prizes,
        public readonly array $rawPayload,
    ) {
    }
}
