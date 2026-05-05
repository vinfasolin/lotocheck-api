<?php

namespace App\Actions\Games;

use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Services\Lottery\LotteryRuleFactory;
use App\Support\NumberNormalizer;
use InvalidArgumentException;

class UpdateGameAction
{
    public function __construct(
        private readonly LotteryRuleFactory $ruleFactory,
        private readonly GenerateLotomaniaMirrorAction $generateMirror,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function execute(LotteryGame $game, array $data): LotteryGame
    {
        $type = LotteryTypeEnum::from($data['lottery_type'] ?? $game->lottery_type->value);
        $rule = $this->ruleFactory->make($type);
        $numbers = array_key_exists('numbers', $data)
            ? NumberNormalizer::normalizeList($data['numbers'])
            : $game->numbers;

        $rule->validateNumbers($numbers);

        $useMirror = (bool) ($data['use_mirror'] ?? $game->use_mirror);
        $mirrorNumbers = null;

        if ($useMirror && $type !== LotteryTypeEnum::Lotomania) {
            throw new InvalidArgumentException('Aposta espelho é suportada apenas para Lotomania.');
        }

        if ($useMirror) {
            $mirrorNumbers = $this->generateMirror->execute($numbers);
        }

        $game->fill([
            'lottery_type' => $type,
            'name' => $data['name'] ?? $game->name,
            'numbers' => $numbers,
            'mirror_numbers' => $mirrorNumbers,
            'use_mirror' => $useMirror,
            'notify_by_email' => (bool) ($data['notify_by_email'] ?? $game->notify_by_email),
            'alert_email' => $data['alert_email'] ?? $game->alert_email,
            'is_active' => (bool) ($data['is_active'] ?? $game->is_active),
        ])->save();

        return $game->refresh();
    }
}
