<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Checks\CheckUserGamesAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\GameCheckResource;
use App\Models\GameCheck;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameCheckController extends Controller
{
    public function checkMyGames(Request $request, CheckUserGamesAction $action): JsonResponse
    {
        $checks = $action
            ->execute($request->user())
            ->map(function ($check) {
                return $check->load(['game', 'result']);
            });

        return response()->json([
            'message' => 'Jogos conferidos com sucesso.',
            'checks' => GameCheckResource::collection($checks),
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $checks = GameCheck::query()
            ->whereHas('game', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['game', 'result'])
            ->latest('checked_at')
            ->paginate((int) $request->integer('per_page', 15));

        return response()->json(GameCheckResource::collection($checks)->response()->getData(true));
    }

    public function winners(Request $request): JsonResponse
    {
        $checks = GameCheck::query()
            ->whereHas('game', fn ($query) => $query->where('user_id', $request->user()->id))
            ->where('has_prize', true)
            ->with(['game', 'result'])
            ->latest('checked_at')
            ->paginate((int) $request->integer('per_page', 15));

        return response()->json(GameCheckResource::collection($checks)->response()->getData(true));
    }
}