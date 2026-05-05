<?php

namespace App\Actions\Checks;

use App\Actions\Results\SyncLatestResultAction;
use App\Models\User;
use Illuminate\Support\Collection;

class CheckUserGamesAction
{
    public function __construct(
        private readonly SyncLatestResultAction $syncLatestResult,
        private readonly CheckGameAgainstResultAction $checkGame,
    ) {
    }

    /**
     * @return Collection<int, mixed>
     */
    public function execute(User $user): Collection
    {
        $games = $user->lotteryGames()->where('is_active', true)->get();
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
