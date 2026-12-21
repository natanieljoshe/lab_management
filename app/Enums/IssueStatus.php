<?php

namespace App\Enums;

enum IssueStatus: string
{
    case OPEN = 'OPEN';
    case IN_PROGRESS = 'IN_PROGRESS';
    case WAITING_EXTERNAL = 'WAITING_EXTERNAL';
    case RESOLVED = 'RESOLVED';
    case CLOSED = 'CLOSED';
    case REJECTED = 'REJECTED';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Open',
            self::IN_PROGRESS => 'In Progress',
            self::WAITING_EXTERNAL => 'Menunggu Pihak Luar',
            self::RESOLVED => 'Resolved',
            self::CLOSED => 'Closed',
            self::REJECTED => 'Rejected',
        };
    }

    public function userLabel(): string
    {
        return match ($this) {
            self::OPEN => 'Menunggu ditangani',
            self::IN_PROGRESS => 'Sedang ditangani',
            self::WAITING_EXTERNAL => 'Diteruskan ke pihak terkait',
            self::RESOLVED => 'Selesai (menunggu konfirmasi)',
            self::CLOSED => 'Ditutup',
            self::REJECTED => 'Ditolak',
        };
    }

    /**
     * @return list<string>
     */
    public static function activeValues(): array
    {
        return [
            self::OPEN->value,
            self::IN_PROGRESS->value,
            self::WAITING_EXTERNAL->value,
        ];
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::CLOSED, self::REJECTED], true);
    }

    public function canTransitionTo(self $next): bool
    {
        if ($this === $next) {
            return true;
        }

        return match ($this) {
            self::OPEN => in_array($next, [self::IN_PROGRESS, self::WAITING_EXTERNAL, self::RESOLVED, self::REJECTED], true),
            self::IN_PROGRESS => in_array($next, [self::WAITING_EXTERNAL, self::RESOLVED, self::REJECTED], true),
            self::WAITING_EXTERNAL => in_array($next, [self::IN_PROGRESS, self::RESOLVED], true),
            self::RESOLVED => in_array($next, [self::IN_PROGRESS, self::CLOSED], true),
            self::CLOSED, self::REJECTED => false,
        };
    }
}
