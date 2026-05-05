<?php

namespace App\Actions\Checks;

use App\Actions\Results\SyncLatestResultAction;
use App\Models\LotteryGame;
use Illuminate\Support\Collection;

class CheckAllActiveGamesAction
{
    public function __construct(
        private readonly SyncLatestResultAction $syncLatestResult,
        private readonly CheckGameAgainstResultAction $checkGame,
    ) {
    }

    /**
     * @return Collection<int, mixed>
     */
    public function execute(): Collection
    {
        $games = LotteryGame::query()->where('is_active', true)->get();
        $resultsByType = collect();
        $checks = collect();

        foreach ($games->pluck('lottery_type')->unique() as $type) {
            $resultsByType->put($type->value, $this->syncLatestResult->execute($type));
        }

        foreach ($games as $game) {
            $result = $resultsByType->get($game->lottery_type->value);

            if ($result) {
                $checks = $checks->merge($this->checkGame->execute($game, $result));
            }
        }

        return $checks->values();
    }
}
