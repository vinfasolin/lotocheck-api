<?php

namespace Database\Factories;

use App\Enums\LotteryTypeEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LotteryGameFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Jogo de teste',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'use_mirror' => false,
            'notify_by_email' => false,
            'is_active' => true,
        ];
    }
}
