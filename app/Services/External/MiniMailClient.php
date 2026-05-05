<?php

namespace App\Services\External;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class MiniMailClient
{
    /**
     * @return array<string, mixed>
     */
    public function send(string $to, string $subject, string $html, ?string $text = null): array
    {
        $baseUrl = config('mini_mail.base_url');

        if (! $baseUrl) {
            throw new RuntimeException('MINI_MAIL_BASE_URL não configurado.');
        }

        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if ($apiKey = config('mini_mail.api_key')) {
            $headers['X-Api-Key'] = $apiKey;
        }

        $response = Http::baseUrl((string) $baseUrl)
            ->withHeaders($headers)
            ->timeout((int) config('mini_mail.timeout', 20))
            ->post('/send', [
                'to' => $to,
                'subject' => $subject,
                'html' => $html,
                'text' => $text,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Falha ao enviar e-mail pela Mini Mail API: '.$response->body());
        }

        return $response->json() ?: ['ok' => true];
    }
}
