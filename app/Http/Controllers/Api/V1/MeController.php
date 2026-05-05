<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameCheckResource;
use App\Http\Resources\LotteryGameResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'games_count' => $user->lotteryGames()->count(),
            'active_games_count' => $user->lotteryGames()->where('is_active', true)->count(),
            'winner_checks_count' => $user->lotteryGames()
                ->whereHas('checks', fn ($query) => $query->where('has_prize', true))
                ->count(),
            'latest_games' => LotteryGameResource::collection(
                $user->lotteryGames()->latest()->limit(5)->get()
            ),
            'latest_checks' => GameCheckResource::collection(
                \App\Models\GameCheck::query()
                    ->whereHas('game', fn ($query) => $query->where('user_id', $user->id))
                    ->with(['game', 'result'])
                    ->latest('checked_at')
                    ->limit(5)
                    ->get()
            ),
        ]);
    }
}
