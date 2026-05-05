<?php

namespace Tests\Feature\Games;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_own_game(): void
    {
        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $game = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega antiga',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->putJson("/api/v1/games/{$game->id}", [
                'lottery_type' => 'megasena',
                'name' => 'Minha Mega atualizada',
                'numbers' => ['01', '02', '03', '04', '05', '06'],
                'use_mirror' => false,
                'notify_by_email' => true,
                'alert_email' => 'vinicius.fasolin.teste@gmail.com',
                'is_active' => true,
            ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo atualizado com sucesso.')
            ->assertJsonPath('game.lottery_type', 'megasena')
            ->assertJsonPath('game.lottery_label', 'Mega-Sena')
            ->assertJsonPath('game.name', 'Minha Mega atualizada')
            ->assertJsonPath('game.numbers', ['01', '02', '03', '04', '05', '06'])
            ->assertJsonPath('game.mirror_numbers', null)
            ->assertJsonPath('game.use_mirror', false)
            ->assertJsonPath('game.notify_by_email', true)
            ->assertJsonPath('game.alert_email', 'vinicius.fasolin.teste@gmail.com')
            ->assertJsonPath('game.is_active', true);

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
            'user_id' => $user->id,
            'lottery_type' => 'megasena',
            'name' => 'Minha Mega atualizada',
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);
    }

    public function test_user_can_update_lotomania_game_to_use_mirror(): void
    {
        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $numbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(0, 49)
        );

        $mirrorNumbers = array_map(
            static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            range(50, 99)
        );

        $game = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::Lotomania,
            'name' => 'Lotomania sem espelho',
            'numbers' => $numbers,
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->putJson("/api/v1/games/{$game->id}", [
                'lottery_type' => 'lotomania',
                'name' => 'Lotomania com espelho',
                'numbers' => $numbers,
                'use_mirror' => true,
                'notify_by_email' => true,
                'alert_email' => 'vinicius.fasolin.teste@gmail.com',
                'is_active' => true,
            ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo atualizado com sucesso.')
            ->assertJsonPath('game.lottery_type', 'lotomania')
            ->assertJsonPath('game.lottery_label', 'Lotomania')
            ->assertJsonPath('game.name', 'Lotomania com espelho')
            ->assertJsonPath('game.numbers', $numbers)
            ->assertJsonPath('game.use_mirror', true)
            ->assertJsonPath('game.mirror_numbers', $mirrorNumbers);

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
            'user_id' => $user->id,
            'lottery_type' => 'lotomania',
            'name' => 'Lotomania com espelho',
            'use_mirror' => true,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
        ]);
    }

    public function test_user_cannot_update_another_user_game(): void
    {
        $owner = User::query()->create([
            'name' => 'Dono do Jogo',
            'email' => 'dono.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $otherUser = User::query()->create([
            'name' => 'Outro Usuário',
            'email' => 'outro.usuario.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $game = LotteryGame::query()->create([
            'user_id' => $owner->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Jogo de outro usuário',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $otherUser->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->putJson("/api/v1/games/{$game->id}", [
                'lottery_type' => 'megasena',
                'name' => 'Tentativa indevida',
                'numbers' => ['01', '02', '03', '04', '05', '06'],
                'use_mirror' => false,
                'notify_by_email' => true,
                'alert_email' => 'outro.usuario.teste@gmail.com',
                'is_active' => true,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
            'user_id' => $owner->id,
            'name' => 'Jogo de outro usuário',
            'notify_by_email' => false,
            'alert_email' => null,
        ]);
    }

    public function test_user_cannot_update_game_with_repeated_numbers(): void
    {
        $user = User::query()->create([
            'name' => 'Vinicius Fasolin',
            'email' => 'vinicius.fasolin.teste@gmail.com',
            'password' => bcrypt('Senha123'),
            'provider' => AuthProviderEnum::Email,
        ]);

        $game = LotteryGame::query()->create([
            'user_id' => $user->id,
            'lottery_type' => LotteryTypeEnum::MegaSena,
            'name' => 'Minha Mega',
            'numbers' => ['08', '24', '27', '37', '47', '55'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->putJson("/api/v1/games/{$game->id}", [
                'lottery_type' => 'megasena',
                'name' => 'Mega inválida repetida',
                'numbers' => ['08', '08', '27', '37', '47', '55'],
                'use_mirror' => false,
                'notify_by_email' => false,
                'alert_email' => null,
                'is_active' => true,
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['numbers'])
            ->assertJsonPath('message', 'O jogo não pode conter números repetidos.');
    }
}