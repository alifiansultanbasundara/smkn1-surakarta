<?php

namespace App\Enums;

enum TipePegawai: string
{
    case Guru = 'guru';
    case Karyawan = 'karyawan';

    public function label(): string
    {
        return match ($this) {
            self::Guru => 'Guru',
            self::Karyawan => 'Karyawan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Guru => 'bg-primary',
            self::Karyawan => 'bg-secondary',
        };
    }
}
