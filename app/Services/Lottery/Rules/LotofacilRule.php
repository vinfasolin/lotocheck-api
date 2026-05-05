<?php

namespace App\Services\Lottery\Rules;

use App\Enums\LotteryTypeEnum;

class LotofacilRule extends AbstractLotteryRule
{
    public function type(): LotteryTypeEnum
    {
        return LotteryTypeEnum::Lotofacil;
    }
}
