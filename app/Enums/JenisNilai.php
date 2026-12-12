<?php

namespace App\Enums;

enum JenisNilai: string
{
    case Tugas = 'tugas';
    case UlanganHarian = 'ulangan_harian';
    case Uts = 'uts';
    case Uas = 'uas';

    public function label(): string
    {
        return match ($this) {
            self::Tugas => 'Tugas',
            self::UlanganHarian => 'Ulangan Harian',
            self::Uts => 'UTS',
            self::Uas => 'UAS',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Tugas => 'bg-info text-dark',
            self::UlanganHarian => 'bg-primary',
            self::Uts => 'bg-warning text-dark',
            self::Uas => 'bg-danger',
        };
    }

    public function isTunggal(): bool
    {
        return $this === self::Uts || $this === self::Uas;
    }
}
