<?php

namespace App\Enums;

enum StatusLowongan: string
{
    case Buka = 'buka';
    case Tutup = 'tutup';

    public function label(): string
    {
        return match ($this) {
            self::Buka => 'Dibuka',
            self::Tutup => 'Ditutup',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Buka => 'bg-success',
            self::Tutup => 'bg-secondary',
        };
    }
}
