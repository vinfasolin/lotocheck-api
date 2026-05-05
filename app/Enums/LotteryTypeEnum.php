<?php

namespace App\Enums;

enum LotteryTypeEnum: string
{
    case MegaSena = 'megasena';
    case Quina = 'quina';
    case Lotofacil = 'lotofacil';
    case Lotomania = 'lotomania';

    public function label(): string
    {
        return config("lottery.types.{$this->value}.label", $this->value);
    }

    public function apiSlug(): string
    {
        return config("lottery.types.{$this->value}.api_slug", $this->value);
    }
}
