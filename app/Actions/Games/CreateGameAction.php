<?php

namespace App\Actions\Games;

use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Models\User;
use App\Services\Lottery\LotteryRuleFactory;
use App\Support\NumberNormalizer;
use InvalidArgumentException;

class CreateGameAction
{
    public function __construct(
        private readonly LotteryRuleFactory $ruleFactory,
        private readonly GenerateLotomaniaMirrorAction $generateMirror,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function execute(User $user, array $data): LotteryGame
    {
        $type = LotteryTypeEnum::from($data['lottery_type']);
        $rule = $this->ruleFactory->make($type);
        $numbers = NumberNormalizer::normalizeList($data['numbers'] ?? []);

        $rule->validateNumbers($numbers);

        $useMirror = (bool) ($data['use_mirror'] ?? false);
        $mirrorNumbers = null;

        if ($useMirror && $type !== LotteryTypeEnum::Lotomania) {
            throw new InvalidArgumentException('Aposta espelho é suportada apenas para Lotomania.');
        }

        if ($useMirror) {
            $mirrorNumbers = $this->generateMirror->execute($numbers);
        }

        return LotteryGame::create([
            'user_id' => $user->id,
            'lottery_type' => $type,
            'name' => $data['name'],
            'numbers' => $numbers,
            'mirror_numbers' => $mirrorNumbers,
            'use_mirror' => $useMirror,
            'notify_by_email' => (bool) ($data['notify_by_email'] ?? false),
            'alert_email' => $data['alert_email'] ?? $user->email,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);
    }
}
