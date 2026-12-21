<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class HelpdeskMail extends Mailable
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
        public readonly string $recipientName = 'Pengguna',
    ) {
    }

    public function withRecipientName(string $name): self
    {
        $resolved = trim($name) !== '' ? trim($name) : 'Pengguna';

        return new self(
            event: $this->event,
            ticketCode: $this->ticketCode,
            emailSubject: $this->emailSubject,
            lines: $this->lines,
            actionText: $this->actionText,
            actionUrl: $this->actionUrl,
            recipientName: $resolved,
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    public function content(): Content
    {
        $cleanLines = array_values(array_filter(
            array_map(static fn (string $line): string => trim($line), $this->lines),
            static fn (string $line): bool => $line !== '',
        ));

        return new Content(
            view: 'emails.helpdesk-notification',
            text: 'emails.helpdesk-notification-text',
            with: [
                'recipientName' => $this->recipientName,
                'emailSubject' => $this->emailSubject,
                'event' => $this->event,
                'ticketCode' => $this->ticketCode,
                'eyebrow' => $this->eyebrow(),
                'heading' => $this->heading(),
                'lines' => $cleanLines,
                'actionText' => $this->actionText,
                'actionUrl' => $this->actionUrl,
            ],
        );
    }

    private function eyebrow(): string
    {
        return match (true) {
            str_starts_with($this->event, 'repair.') => 'Perbaikan Perangkat',
            str_starts_with($this->event, 'issue.') => 'Kendala Laboratorium',
            str_starts_with($this->event, 'suggestion.') => 'Kotak Saran',
            default => 'Helpdesk Laboratorium',
        };
    }

    private function heading(): string
    {
        $heading = preg_replace('/^\[Helpdesk\]\s*/i', '', $this->emailSubject) ?? $this->emailSubject;
        if ($this->ticketCode) {
            $heading = preg_replace('/\s*:\s*' . preg_quote($this->ticketCode, '/') . '$/', '', $heading) ?? $heading;
        }

        return trim($heading) !== '' ? trim($heading) : $this->emailSubject;
    }
}
