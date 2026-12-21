<?php

namespace App\Enums;

enum IssueCategory: string
{
    case FACILITY = 'FACILITY';
    case NETWORK = 'NETWORK';
    case SOFTWARE = 'SOFTWARE';
    case SERVICE = 'SERVICE';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::FACILITY => 'Fasilitas Lab (AC, Listrik, Proyektor, Kebersihan)',
            self::NETWORK => 'Jaringan & WiFi',
            self::SOFTWARE => 'Software & Lisensi',
            self::SERVICE => 'Pelayanan Lab',
            self::OTHER => 'Lainnya',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::FACILITY => 'Fasilitas',
            self::NETWORK => 'Jaringan',
            self::SOFTWARE => 'Software',
            self::SERVICE => 'Layanan',
            self::OTHER => 'Lainnya',
        };
    }
}
