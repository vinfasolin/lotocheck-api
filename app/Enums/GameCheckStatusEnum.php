<?php

namespace App\Enums;

enum GameCheckStatusEnum: string
{
    case Checked = 'checked';
    case PrizeFound = 'prize_found';
    case Notified = 'notified';
}
