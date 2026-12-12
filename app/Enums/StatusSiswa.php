<?php

namespace App\Enums;

enum StatusSiswa: string
{
    case Aktif = 'aktif';
    case Lulus = 'lulus';
    case Pindah = 'pindah';
    case Keluar = 'keluar';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Lulus => 'Lulus',
            self::Pindah => 'Pindah',
            self::Keluar => 'Keluar',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Aktif => 'bg-success',
            self::Lulus => 'bg-primary',
            self::Pindah => 'bg-warning text-dark',
            self::Keluar => 'bg-secondary',
        };
    }
}
