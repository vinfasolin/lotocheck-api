<?php

namespace App\Actions\Checks;

use App\Actions\Notifications\SendPrizeNotificationAction;
use App\Models\GameCheck;
use App\Models\LotteryGame;
use App\Models\LotteryResult;
use App\Services\Lottery\LotteryRuleFactory;
use App\Support\MoneyParser;
use Illuminate\Support\Collection;

class CheckGameAgainstResultAction
{
    public function __construct(
        private readonly LotteryRuleFactory $ruleFactory,
        private readonly SendPrizeNotificationAction $sendNotification,
    ) {
    }

    /**
     * @return Collection<int, GameCheck>
     */
    public function execute(LotteryGame $game, LotteryResult $result): Collection
    {
        $rule = $this->ruleFactory->make($game->lottery_type);
        $checks = collect();

        $checks->push($this->checkNumbers($game, $result, $game->numbers, false));

        if ($game->use_mirror && is_array($game->mirror_numbers)) {
            $checks->push($this->checkNumbers($game, $result, $game->mirror_numbers, true));
        }

        $game->forceFill(['last_checked_contest' => $result->contest_number])->save();

        return $checks;
    }

    /**
     * @param array<int, string> $numbers
     */
    private function checkNumbers(LotteryGame $game, LotteryResult $result, array $numbers, bool $isMirror): GameCheck
    {
        $rule = $this->ruleFactory->make($game->lottery_type);
        $comparison = $rule->compare($numbers, $result->numbers);
        $prize = $comparison->hasPrize ? $this->findPrize($result->prizes ?? [], $comparison->hitsCount) : null;

        $check = GameCheck::updateOrCreate(
            [
                'lottery_game_id' => $game->id,
                'lottery_result_id' => $result->id,
                'is_mirror' => $isMirror,
            ],
            [
                'contest_number' => $result->contest_number,
                'checked_numbers' => $numbers,
                'drawn_numbers' => $result->numbers,
                'hit_numbers' => $comparison->hitNumbers,
                'hits_count' => $comparison->hitsCount,
                'prize_label' => $prize['label'] ?? $comparison->prizeLabel,
                'prize_amount' => $prize['amount'] ?? null,
                'has_prize' => $comparison->hasPrize,
                'checked_at' => now(),
            ]
        );

        if ($check->has_prize) {
            $this->sendNotification->execute($check);
        }

        return $check->refresh();
    }

    /**
     * @param array<int, array<string, mixed>> $prizes
     * @return array{label: string|null, amount: float|null}|null
     */
    private function findPrize(array $prizes, int $hitsCount): ?array
    {
        foreach ($prizes as $prize) {
            $description = (string) ($prize['descricao'] ?? $prize['description'] ?? '');

            if (preg_match('/\b'.$hitsCount.'\b/', $description) === 1) {
                return [
                    'label' => $description ?: "{$hitsCount} acertos",
                    'amount' => MoneyParser::toFloat($prize['valorPremio'] ?? $prize['valor'] ?? null),
                ];
            }
        }

        return [
            'label' => $hitsCount === 1 ? '1 acerto' : "{$hitsCount} acertos",
            'amount' => null,
        ];
    }
}
