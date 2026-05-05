<?php

namespace Database\Factories;

use App\Enums\LotteryTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class LotteryResultFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'contest_number' => fake()->unique()->numberBetween(1000, 9999),
            'draw_date' => now()->toDateString(),
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'prizes' => [],
            'raw_payload' => [],
            'synced_at' => now(),
        ];
    }
}
