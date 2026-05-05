<?php

namespace Tests\Feature\Games;

use App\Enums\AuthProviderEnum;
use App\Enums\LotteryTypeEnum;
use App\Models\LotteryGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_delete_own_game(): void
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
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => true,
            'alert_email' => 'vinicius.fasolin.teste@gmail.com',
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/v1/games/{$game->id}");

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo excluído com sucesso.');

        $this->assertDatabaseMissing('lottery_games', [
            'id' => $game->id,
        ]);
    }

    public function test_user_cannot_delete_another_user_game(): void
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
            ->deleteJson("/api/v1/games/{$game->id}");

        $response->assertForbidden();

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
            'user_id' => $owner->id,
            'name' => 'Jogo de outro usuário',
        ]);
    }

    public function test_guest_user_can_delete_own_game(): void
    {
        $guest = User::query()->create([
            'name' => 'Visitante Teste',
            'email' => null,
            'password' => null,
            'provider' => AuthProviderEnum::Guest,
            'guest_ip_hash' => hash('sha256', '127.0.0.1'),
            'guest_user_agent' => 'PHPUnit',
        ]);

        $game = LotteryGame::query()->create([
            'user_id' => $guest->id,
            'lottery_type' => LotteryTypeEnum::Lotomania,
            'name' => 'Lotomania visitante',
            'numbers' => array_map(
                static fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                range(0, 49)
            ),
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $token = $guest->createToken('test-token')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/v1/games/{$game->id}");

        $response->assertOk()
            ->assertJsonPath('message', 'Jogo excluído com sucesso.');

        $this->assertDatabaseMissing('lottery_games', [
            'id' => $game->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_delete_game(): void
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
            'numbers' => ['01', '02', '03', '04', '05', '06'],
            'mirror_numbers' => null,
            'use_mirror' => false,
            'notify_by_email' => false,
            'alert_email' => null,
            'is_active' => true,
        ]);

        $response = $this->deleteJson("/api/v1/games/{$game->id}");

        $response->assertUnauthorized();

        $this->assertDatabaseHas('lottery_games', [
            'id' => $game->id,
        ]);
    }
}