<?php

namespace App\Support;

use App\Mail\HelpdeskMail;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HelpdeskNotifier
{
    /**
     * @return Collection<int, User>
     */
    public static function adminRecipients(): Collection
    {
        return User::whereHas('unit', fn ($q) => $q->where('name', 'ADMIN'))->get();
    }

    /**
     * Send email safely without failing the HTTP request on mailer errors.
     *
     * @param iterable<int, User|null>|User|null $recipients
     */
    public static function send(iterable|User|null $recipients, HelpdeskMail $mail, ?string $excludeUserId = null): void
    {
        if ($recipients === null) {
            return;
        }

        $users = $recipients instanceof User ? collect([$recipients]) : collect($recipients);
        $seenEmails = [];
        $seenIds = [];

        foreach ($users as $user) {
            if (!$user instanceof User) {
                continue;
            }

            if ($excludeUserId !== null && (string) $user->id === $excludeUserId) {
                continue;
            }

            if (isset($seenIds[(string) $user->id])) {
                continue;
            }

            $email = strtolower(trim((string) $user->email));
            if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                continue;
            }

            if (isset($seenEmails[$email])) {
                continue;
            }

            $seenIds[(string) $user->id] = true;
            $seenEmails[$email] = true;

            try {
                Mail::to($email)->send($mail->withRecipientName((string) ($user->name ?? 'Pengguna')));
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email Helpdesk: ' . $e->getMessage(), [
                    'event' => $mail->event,
                    'ticket_code' => $mail->ticketCode,
                    'recipient_id' => $user->id,
                ]);
            }
        }
    }
}
