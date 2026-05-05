<?php

namespace App\Console\Commands;

use App\Actions\Results\SyncLatestResultAction;
use App\Enums\LotteryTypeEnum;
use Illuminate\Console\Command;

class SyncLotteryResultsCommand extends Command
{
    protected $signature = 'lottery:sync-latest {lottery? : Optional lottery type}';

    protected $description = 'Sync latest lottery results from public API.';

    public function handle(SyncLatestResultAction $action): int
    {
        $types = $this->argument('lottery')
            ? [LotteryTypeEnum::from($this->argument('lottery'))]
            : LotteryTypeEnum::cases();

        foreach ($types as $type) {
            $this->info("Syncing {$type->label()}...");
            $result = $action->execute($type);
            $this->line("{$type->label()} concurso {$result->contest_number} sincronizado.");
        }

        return self::SUCCESS;
    }
}
