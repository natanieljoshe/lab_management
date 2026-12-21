<?php

namespace App\Enums;

enum SuggestionStatus: string
{
    case SUBMITTED = 'SUBMITTED';
    case UNDER_REVIEW = 'UNDER_REVIEW';
    case ACCEPTED = 'ACCEPTED';
    case IMPLEMENTED = 'IMPLEMENTED';
    case DECLINED = 'DECLINED';

    public function label(): string
    {
        return match ($this) {
            self::SUBMITTED => 'Diajukan',
            self::UNDER_REVIEW => 'Ditinjau',
            self::ACCEPTED => 'Diterima',
            self::IMPLEMENTED => 'Diterapkan',
            self::DECLINED => 'Ditolak',
        };
    }

    public function canTransitionTo(self $next): bool
    {
        if ($this === $next) {
            return true;
        }

        return match ($this) {
            self::SUBMITTED => in_array($next, [self::UNDER_REVIEW, self::ACCEPTED, self::DECLINED], true),
            self::UNDER_REVIEW => in_array($next, [self::ACCEPTED, self::DECLINED], true),
            self::ACCEPTED => in_array($next, [self::IMPLEMENTED, self::DECLINED], true),
            self::IMPLEMENTED, self::DECLINED => false,
        };
    }
}
