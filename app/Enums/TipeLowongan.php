<?php

namespace App\Enums;

enum TipeLowongan: string
{
    case MagangPkl = 'magang_pkl';
    case Kerja = 'kerja';

    public function label(): string
    {
        return match ($this) {
            self::MagangPkl => 'Magang / PKL',
            self::Kerja => 'Lowongan Kerja',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::MagangPkl => 'bg-info text-dark',
            self::Kerja => 'bg-primary',
        };
    }
}
