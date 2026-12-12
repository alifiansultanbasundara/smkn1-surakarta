<?php

namespace App\Enums;

enum KelompokMapel: string
{
    case Umum = 'umum';
    case Kejuruan = 'kejuruan';

    public function label(): string
    {
        return match ($this) {
            self::Umum => 'Umum',
            self::Kejuruan => 'Kejuruan',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Umum => 'bg-secondary',
            self::Kejuruan => 'bg-primary',
        };
    }
}
