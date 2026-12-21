<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HelpdeskEmailNotification extends Notification
{
    /**
     * @param array<int, string> $lines
     */
    public function __construct(
        public readonly string $event,
        public readonly ?string $ticketCode,
        public readonly string $emailSubject,
        public readonly array $lines,
        public readonly ?string $actionText = null,
        public readonly ?string $actionUrl = null,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name = isset($notifiable->name) && trim((string) $notifiable->name) !== ''
            ? (string) $notifiable->name
            : 'Pengguna';

        $mail = (new MailMessage())
            ->subject($this->emailSubject)
            ->greeting("Halo {$name},");

        foreach ($this->lines as $line) {
            $trimmed = trim((string) $line);
            if ($trimmed !== '') {
                $mail->line($trimmed);
            }
        }

        if ($this->actionText && $this->actionUrl) {
            $mail->action($this->actionText, $this->actionUrl);
        }

        return $mail->salutation('Salam, Tim Pengelola Laboratorium');
    }
}
