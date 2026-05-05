<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GameCheckController;
use App\Http\Controllers\Api\V1\LotteryGameController;
use App\Http\Controllers\Api\V1\LotteryResultController;
use App\Http\Controllers\Api\V1\MeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'name' => config('app.name'),
        'status' => 'ok',
        'php' => PHP_VERSION,
        'time' => now()->toISOString(),
    ]));

    Route::prefix('auth')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/google', [AuthController::class, 'google']);
        Route::post('/guest', [AuthController::class, 'guest']);

        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
        });
    });

    Route::get('/results/latest/{lottery}', [LotteryResultController::class, 'latest']);
    Route::get('/results/{lottery}/{contest}', [LotteryResultController::class, 'byContest'])
        ->whereNumber('contest');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me/summary', [MeController::class, 'summary']);

        Route::apiResource('games', LotteryGameController::class);
        Route::post('/games/{game}/check', [LotteryGameController::class, 'check']);

        Route::post('/results/sync/latest/{lottery}', [LotteryResultController::class, 'syncLatest']);
        Route::post('/results/sync/{lottery}/{contest}', [LotteryResultController::class, 'syncByContest'])
            ->whereNumber('contest');

        Route::post('/checks/my-games', [GameCheckController::class, 'checkMyGames']);
        Route::get('/checks/history', [GameCheckController::class, 'history']);
        Route::get('/checks/winners', [GameCheckController::class, 'winners']);
    });
});
