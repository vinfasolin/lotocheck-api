<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Checks\CheckGameAgainstResultAction;
use App\Actions\Games\CreateGameAction;
use App\Actions\Games\DeleteGameAction;
use App\Actions\Games\UpdateGameAction;
use App\Actions\Results\SyncLatestResultAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Games\StoreGameRequest;
use App\Http\Requests\Games\UpdateGameRequest;
use App\Http\Resources\GameCheckResource;
use App\Http\Resources\LotteryGameResource;
use App\Models\LotteryGame;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LotteryGameController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $games = $request->user()
            ->lotteryGames()
            ->latest()
            ->paginate((int) $request->integer('per_page', 15));

        return response()->json(LotteryGameResource::collection($games)->response()->getData(true));
    }

    public function store(StoreGameRequest $request, CreateGameAction $action): JsonResponse
    {
        $game = $action->execute($request->user(), $request->validated());

        return response()->json([
            'message' => 'Jogo cadastrado com sucesso.',
            'game' => new LotteryGameResource($game),
        ], 201);
    }

    public function show(Request $request, LotteryGame $game): JsonResponse
    {
        abort_unless($game->user_id === $request->user()->id, 403);

        return response()->json([
            'game' => new LotteryGameResource($game),
        ]);
    }

    public function update(UpdateGameRequest $request, LotteryGame $game, UpdateGameAction $action): JsonResponse
    {
        abort_unless($game->user_id === $request->user()->id, 403);

        $game = $action->execute($game, $request->validated());

        return response()->json([
            'message' => 'Jogo atualizado com sucesso.',
            'game' => new LotteryGameResource($game),
        ]);
    }

    public function destroy(Request $request, LotteryGame $game, DeleteGameAction $action): JsonResponse
    {
        abort_unless($game->user_id === $request->user()->id, 403);

        $action->execute($game);

        return response()->json([
            'message' => 'Jogo excluído com sucesso.',
        ]);
    }

    public function check(
        Request $request,
        LotteryGame $game,
        SyncLatestResultAction $syncLatestResult,
        CheckGameAgainstResultAction $checkGame,
    ): JsonResponse {
        abort_unless($game->user_id === $request->user()->id, 403);

        $result = $syncLatestResult->execute($game->lottery_type);

        $checks = $checkGame
            ->execute($game, $result)
            ->map(function ($check) {
                return $check->load(['game', 'result']);
            });

        return response()->json([
            'message' => 'Jogo conferido com sucesso.',
            'checks' => GameCheckResource::collection($checks),
        ]);
    }
}