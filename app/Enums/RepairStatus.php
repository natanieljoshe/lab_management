<?php

namespace App\Enums;

enum RepairStatus: string
{
    case PENDING = 'PENDING';
    case IN_PROGRESS = 'IN_PROGRESS';
    case WAITING_EXTERNAL = 'WAITING_EXTERNAL';
    case FIXED = 'FIXED';
    case UNREPAIRABLE = 'UNREPAIRABLE';
    case CANCELLED = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::WAITING_EXTERNAL => 'Menunggu Pihak Luar',
            self::FIXED => 'Berhasil Diperbaiki',
            self::UNREPAIRABLE => 'Tidak Dapat Diperbaiki',
            self::CANCELLED => 'Dibatalkan / Ditolak',
        };
    }

    public function userLabel(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu diproses',
            self::IN_PROGRESS => 'Sedang diproses',
            self::WAITING_EXTERNAL => 'Diteruskan ke pihak terkait',
            self::FIXED => 'Berhasil diperbaiki',
            self::UNREPAIRABLE => 'Rusak permanen / menunggu penggantian',
            self::CANCELLED => 'Dibatalkan / ditolak',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [
            self::PENDING,
            self::IN_PROGRESS,
            self::WAITING_EXTERNAL,
        ], true);
    }

    /**
     * @return list<string>
     */
    public static function activeValues(): array
    {
        return [
            self::PENDING->value,
            self::IN_PROGRESS->value,
            self::WAITING_EXTERNAL->value,
        ];
    }

    public function canTransitionTo(self $next): bool
    {
        if ($this === $next) {
            return true;
        }

        return match ($this) {
            self::PENDING => in_array($next, [self::IN_PROGRESS, self::FIXED, self::CANCELLED], true),
            self::IN_PROGRESS => in_array($next, [self::WAITING_EXTERNAL, self::FIXED, self::UNREPAIRABLE], true),
            self::WAITING_EXTERNAL => in_array($next, [self::IN_PROGRESS, self::FIXED, self::UNREPAIRABLE], true),
            self::FIXED => $next === self::UNREPAIRABLE,
            self::UNREPAIRABLE => $next === self::FIXED,
            self::CANCELLED => false,
        };
    }
}
