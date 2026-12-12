<?php

namespace App\Enums;

enum StatusPresensi: string
{
    case Hadir = 'hadir';
    case Sakit = 'sakit';
    case Izin = 'izin';
    case Alpha = 'alpha';

    public function label(): string
    {
        return match ($this) {
            self::Hadir => 'Hadir',
            self::Sakit => 'Sakit',
            self::Izin => 'Izin',
            self::Alpha => 'Alpha',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Hadir => 'bg-success',
            self::Sakit => 'bg-info text-dark',
            self::Izin => 'bg-warning text-dark',
            self::Alpha => 'bg-danger',
        };
    }

    public function bolehBukti(): bool
    {
        return $this === self::Sakit || $this === self::Izin;
    }
}
