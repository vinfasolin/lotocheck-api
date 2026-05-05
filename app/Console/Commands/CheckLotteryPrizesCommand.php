<?php

namespace App\Console\Commands;

use App\Actions\Checks\CheckAllActiveGamesAction;
use Illuminate\Console\Command;

class CheckLotteryPrizesCommand extends Command
{
    protected $signature = 'lottery:check-prizes';

    protected $description = 'Check all active lottery games against latest results.';

    public function handle(CheckAllActiveGamesAction $action): int
    {
        $checks = $action->execute();
        $winners = $checks->where('has_prize', true)->count();

        $this->info("Conferências realizadas: {$checks->count()}");
        $this->info("Possíveis prêmios encontrados: {$winners}");

        return self::SUCCESS;
    }
}
