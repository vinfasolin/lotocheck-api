<?php

namespace App\Services\Lottery\Rules;

use App\Enums\LotteryTypeEnum;

class QuinaRule extends AbstractLotteryRule
{
    public function type(): LotteryTypeEnum
    {
        return LotteryTypeEnum::Quina;
    }
}
