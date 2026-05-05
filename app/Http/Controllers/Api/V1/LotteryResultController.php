<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Results\SyncLatestResultAction;
use App\Actions\Results\SyncResultByContestAction;
use App\Enums\LotteryTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\LotteryResultResource;
use App\Models\LotteryResult;
use Illuminate\Http\JsonResponse;

class LotteryResultController extends Controller
{
    public function latest(string $lottery, SyncLatestResultAction $action): JsonResponse
    {
        $result = $action->execute(LotteryTypeEnum::from($lottery));

        return response()->json([
            'result' => new LotteryResultResource($result),
        ]);
    }

    public function byContest(string $lottery, int $contest, SyncResultByContestAction $action): JsonResponse
    {
        $result = LotteryResult::query()
            ->where('lottery_type', $lottery)
            ->where('contest_number', $contest)
            ->first();

        if (! $result) {
            $result = $action->execute(LotteryTypeEnum::from($lottery), $contest);
        }

        return response()->json([
            'result' => new LotteryResultResource($result),
        ]);
    }

    public function syncLatest(string $lottery, SyncLatestResultAction $action): JsonResponse
    {
        $result = $action->execute(LotteryTypeEnum::from($lottery));

        return response()->json([
            'message' => 'Resultado sincronizado com sucesso.',
            'result' => new LotteryResultResource($result),
        ]);
    }

    public function syncByContest(string $lottery, int $contest, SyncResultByContestAction $action): JsonResponse
    {
        $result = $action->execute(LotteryTypeEnum::from($lottery), $contest);

        return response()->json([
            'message' => 'Resultado sincronizado com sucesso.',
            'result' => new LotteryResultResource($result),
        ]);
    }
}
