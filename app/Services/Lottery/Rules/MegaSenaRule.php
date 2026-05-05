<?php

namespace App\Services\Lottery\Rules;

use App\Enums\LotteryTypeEnum;

class MegaSenaRule extends AbstractLotteryRule
{
    public function type(): LotteryTypeEnum
    {
        return LotteryTypeEnum::MegaSena;
    }
}
