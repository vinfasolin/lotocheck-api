<?php

namespace App\Services\Google;

use Google\Client as GoogleClient;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class GoogleTokenVerifier
{
    /**
     * @return array<string, mixed>
     *
     * @throws ValidationException
     */
    public function verify(string $credential): array
    {
        $clientId = config('google.client_id');

        if (! $clientId) {
            throw new RuntimeException('GOOGLE_CLIENT_ID não configurado.');
        }

        $credential = trim($credential);

        if ($credential === '') {
            throw ValidationException::withMessages([
                'credential' => ['Credencial Google é obrigatória.'],
            ]);
        }

        try {
            $client = new GoogleClient(['client_id' => $clientId]);
            $payload = $client->verifyIdToken($credential);
        } catch (Throwable) {
            throw ValidationException::withMessages([
                'credential' => ['Credencial Google inválida.'],
            ]);
        }

        if (! is_array($payload)) {
            throw ValidationException::withMessages([
                'credential' => ['Credencial Google inválida.'],
            ]);
        }

        if (($payload['aud'] ?? null) !== $clientId) {
            throw ValidationException::withMessages([
                'credential' => ['Credencial Google com audiência inválida.'],
            ]);
        }

        if (empty($payload['sub']) || empty($payload['email'])) {
            throw ValidationException::withMessages([
                'credential' => ['Credencial Google sem dados mínimos do usuário.'],
            ]);
        }

        return $payload;
    }
}