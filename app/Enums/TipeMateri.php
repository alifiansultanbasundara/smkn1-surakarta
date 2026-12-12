<?php

namespace App\Enums;

enum TipeMateri: string
{
    case File = 'file';
    case Link = 'link';

    public function label(): string
    {
        return match ($this) {
            self::File => 'File Modul',
            self::Link => 'Tautan Eksternal',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::File => 'bg-primary',
            self::Link => 'bg-info text-dark',
        };
    }
}
