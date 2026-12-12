<?php

namespace App\Enums;

enum StatusPendaftaranEkskul: string
{
    case Menunggu = 'menunggu';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::Disetujui => 'Disetujui',
            self::Ditolak => 'Ditolak',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Menunggu => 'bg-warning text-dark',
            self::Disetujui => 'bg-success',
            self::Ditolak => 'bg-danger',
            self::Dibatalkan => 'bg-secondary',
        };
    }
}
