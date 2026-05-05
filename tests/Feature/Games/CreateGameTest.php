<?php

namespace Tests\Feature\Games;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_mega_sena_game(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/games', [
            'lottery_type' => 'megasena',
            'name' => 'Minha Mega',
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'use_mirror' => false,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Jogo cadastrado com sucesso.')
            ->assertJsonPath('game.lottery_type', 'megasena')
            ->assertJsonPath('game.lottery_label', 'Mega-Sena')
            ->assertJsonPath('game.name', 'Minha Mega')
            ->assertJsonPath('game.numbers', ['01', '02', '03', '04', '05', '06'])
            ->assertJsonPath('game.use_mirror', false)
            ->assertJsonPath('game.mirror_numbers', null)
            ->assertJsonPath('game.notify_by_email', true)
            ->assertJsonPath('game.alert_email', 'vinicius.fasolin.teste@gmail.com')
            ->assertJsonPath('game.is_active', true);

        $this->assertDatabaseHas('lottery_games', [
            'user_id' => $user->id,
            'lottery_type' => 'megasena',
            'name' => 'Minha Mega',
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);
    }

    public function test_user_can_create_lotomania_game_with_mirror(): void
    {
        $user = User::factory()->create();

        $numbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(0, 49)
        );

        $mirrorNumbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(50, 99)
        );

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/games', [
            'lottery_type' => 'lotomania',
            'name' => 'Minha Lotomania com espelho',
            'numbers' => $numbers,
            'use_mirror' => true,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Jogo cadastrado com sucesso.')
            ->assertJsonPath('game.lottery_type', 'lotomania')
            ->assertJsonPath('game.lottery_label', 'Lotomania')
            ->assertJsonPath('game.name', 'Minha Lotomania com espelho')
            ->assertJsonPath('game.numbers', $numbers)
            ->assertJsonPath('game.use_mirror', true)
            ->assertJsonPath('game.mirror_numbers', $mirrorNumbers);

        $this->assertDatabaseHas('lottery_games', [
            'user_id' => $user->id,
            'lottery_type' => 'lotomania',
            'name' => 'Minha Lotomania com espelho',
            'use_mirror' => true,
        ]);
    }

    public function test_user_cannot_create_game_with_repeated_numbers(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/games', [
            'lottery_type' => 'megasena',
            'name' => 'Mega inválida repetida',
            'numbers' => ['08', '08', '27', '37', '47', '55'],
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['numbers'])
            ->assertJsonPath('message', 'O jogo não pode conter números repetidos.');
    }

    public function test_user_cannot_create_game_with_number_out_of_range(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/games', [
            'lottery_type' => 'megasena',
            'name' => 'Mega inválida fora da faixa',
            'numbers' => ['08', '24', '27', '37', '47', '99'],
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['numbers'])
            ->assertJsonPath('message', 'Mega-Sena aceita apenas números entre 01 e 60.');
    }
}