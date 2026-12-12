<?php

namespace App\Enums;

enum TipePengumpulan: string
{
    case File = 'file';
    case Link = 'link';
    case Keduanya = 'keduanya';

    public function label(): string
    {
        return match ($this) {
            self::File => 'Unggah File',
            self::Link => 'Tautan (URL)',
            self::Keduanya => 'File & Tautan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::File => 'bg-primary',
            self::Link => 'bg-info text-dark',
            self::Keduanya => 'bg-success',
        };
    }

    public function butuhFile(): bool
    {
        return $this === self::File || $this === self::Keduanya;
    }

    public function butuhLink(): bool
    {
        return $this === self::Link || $this === self::Keduanya;
    }
}
