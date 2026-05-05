<?php

namespace App\Actions\Auth;

use App\Enums\AuthProviderEnum;
use App\Models\User;
use App\Services\Google\GoogleTokenVerifier;

class LoginWithGoogleAction
{
    public function __construct(private readonly GoogleTokenVerifier $verifier)
    {
    }

    public function execute(string $credential): User
    {
        $payload = $this->verifier->verify($credential);
        $googleId = (string) $payload['sub'];
        $email = (string) $payload['email'];

        $user = User::query()
            ->where(function ($query) use ($googleId, $email): void {
                $query->where(function ($subQuery) use ($googleId): void {
                    $subQuery->where('provider', AuthProviderEnum::Google->value)
                        ->where('provider_id', $googleId);
                })->orWhere('email', $email);
            })
            ->first();

        if (! $user) {
            $user = new User();
            $user->email = $email;
        }

        $user->fill([
            'name' => $payload['name'] ?? $email,
            'provider' => AuthProviderEnum::Google,
            'provider_id' => $googleId,
            'avatar_url' => $payload['picture'] ?? null,
            'last_login_at' => now(),
        ]);

        $user->save();

        return $user;
    }
}
