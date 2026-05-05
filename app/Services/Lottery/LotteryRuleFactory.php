<?php

namespace App\Services\Lottery;

use App\Enums\LotteryTypeEnum;
use App\Services\Lottery\Contracts\LotteryRule;
use App\Services\Lottery\Rules\LotofacilRule;
use App\Services\Lottery\Rules\LotomaniaRule;
use App\Services\Lottery\Rules\MegaSenaRule;
use App\Services\Lottery\Rules\QuinaRule;
use InvalidArgumentException;

class LotteryRuleFactory
{
    public function make(LotteryTypeEnum|string $type): LotteryRule
    {
        $type = $type instanceof LotteryTypeEnum ? $type : LotteryTypeEnum::from($type);

        return match ($type) {
            LotteryTypeEnum::MegaSena => new MegaSenaRule(),
            LotteryTypeEnum::Quina => new QuinaRule(),
            LotteryTypeEnum::Lotofacil => new LotofacilRule(),
            LotteryTypeEnum::Lotomania => new LotomaniaRule(),
            default => throw new InvalidArgumentException('Loteria não suportada.'),
        };
    }
}
