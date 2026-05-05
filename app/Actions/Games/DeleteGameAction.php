<?php

namespace App\Actions\Games;

use App\Models\LotteryGame;

class DeleteGameAction
{
    public function execute(LotteryGame $game): void
    {
        $game->delete();
    }
}
