<?php

namespace App\Enums;

enum StatusBerita: string
{
    case Draft = 'draft';
    case Terbit = 'terbit';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Terbit => 'Terbit',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'bg-secondary',
            self::Terbit => 'bg-success',
        };
    }
}
