<?php

namespace App\Services\Lottery\Rules;

use App\Enums\LotteryTypeEnum;

class LotomaniaRule extends AbstractLotteryRule
{
    public function type(): LotteryTypeEnum
    {
        return LotteryTypeEnum::Lotomania;
    }
}
