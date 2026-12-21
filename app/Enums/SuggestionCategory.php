<?php

namespace App\Enums;

enum SuggestionCategory: string
{
    case SOFTWARE = 'SOFTWARE';
    case FACILITY = 'FACILITY';
    case POLICY = 'POLICY';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::SOFTWARE => 'Software & Perangkat Pendukung',
            self::FACILITY => 'Fasilitas & Tata Ruang Lab',
            self::POLICY => 'Aturan & Layanan Praktikum',
            self::OTHER => 'Lainnya',
        };
    }
}
