<?php

namespace App\Actions\Notifications;

use App\Enums\NotificationStatusEnum;
use App\Models\EmailNotification;
use App\Models\GameCheck;
use App\Services\External\MiniMailClient;
use Throwable;

class SendPrizeNotificationAction
{
    public function __construct(private readonly MiniMailClient $mailClient)
    {
    }

    public function execute(GameCheck $check): ?EmailNotification
    {
        $check->loadMissing('game.user', 'result');
        $game = $check->game;
        $user = $game->user;

        if (! $check->has_prize || ! $game->notify_by_email || ! $game->alert_email) {
            return null;
        }

        if ($check->notified_at || $check->emailNotification?->status === NotificationStatusEnum::Sent) {
            return $check->emailNotification;
        }

        $subject = "Possível prêmio encontrado no {$game->lottery_type->label()}";
        $html = $this->buildHtml($check);
        $text = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $html));

        $notification = EmailNotification::firstOrCreate(
            ['game_check_id' => $check->id],
            [
                'user_id' => $user->id,
                'to_email' => $game->alert_email,
                'subject' => $subject,
                'status' => NotificationStatusEnum::Pending,
            ]
        );

        if ($notification->status === NotificationStatusEnum::Sent) {
            return $notification;
        }

        try {
            $response = $this->mailClient->send($game->alert_email, $subject, $html, $text);

            $notification->forceFill([
                'status' => NotificationStatusEnum::Sent,
                'provider_response' => $response,
                'error_message' => null,
                'sent_at' => now(),
            ])->save();

            $check->forceFill(['notified_at' => now()])->save();
        } catch (Throwable $exception) {
            $notification->forceFill([
                'status' => NotificationStatusEnum::Failed,
                'error_message' => $exception->getMessage(),
            ])->save();
        }

        return $notification->refresh();
    }

    private function buildHtml(GameCheck $check): string
    {
        $game = $check->game;
        $result = $check->result;
        $mirrorText = $check->is_mirror ? ' <strong>(aposta espelho)</strong>' : '';

        return <<<HTML
            <h2>Possível prêmio encontrado!</h2>
            <p>Seu jogo <strong>{$game->name}</strong>{$mirrorText} foi conferido.</p>
            <ul>
                <li>Loteria: {$game->lottery_type->label()}</li>
                <li>Concurso: {$result->contest_number}</li>
                <li>Acertos: {$check->hits_count}</li>
                <li>Números acertados: {$this->numbersToString($check->hit_numbers)}</li>
                <li>Faixa: {$check->prize_label}</li>
            </ul>
            <p>Confira os detalhes no sistema LotoCheck.</p>
        HTML;
    }

    /**
     * @param array<int, string> $numbers
     */
    private function numbersToString(array $numbers): string
    {
        return implode(', ', $numbers);
    }
}
