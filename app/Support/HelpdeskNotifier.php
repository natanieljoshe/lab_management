<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\HelpdeskEmailNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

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
     * Send email notification safely without failing the HTTP request on mailer errors.
     *
     * @param iterable<int, User|null>|User|null $recipients
     */
    public static function send(iterable|User|null $recipients, HelpdeskEmailNotification $notification, ?string $excludeUserId = null): void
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
                $user->notify($notification);
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim notifikasi email Helpdesk: ' . $e->getMessage(), [
                    'event' => $notification->event,
                    'ticket_code' => $notification->ticketCode,
                    'recipient_id' => $user->id,
                ]);
            }
        }
    }
}
