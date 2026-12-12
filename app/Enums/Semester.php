<?php

namespace App\Enums;

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';

    public function label(): string
    {
        return match ($this) {
            self::Ganjil => 'Ganjil',
            self::Genap => 'Genap',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Ganjil => 'bg-primary',
            self::Genap => 'bg-info text-dark',
        };
    }
}
