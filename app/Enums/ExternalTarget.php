<?php

namespace App\Enums;

enum ExternalTarget: string
{
    case PTIK = 'PTIK';
    case UPPK = 'UPPK';
    case VENDOR = 'VENDOR';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::PTIK => 'PTIK',
            self::UPPK => 'UPPK',
            self::VENDOR => 'Vendor',
            self::OTHER => 'Pihak Lainnya',
        };
    }
}
