<?php

namespace App\Enums;

enum TipeGaleri: string
{
    case Foto = 'foto';
    case Video = 'video';

    public function label(): string
    {
        return match ($this) {
            self::Foto => 'Foto',
            self::Video => 'Video',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Foto => 'bg-primary',
            self::Video => 'bg-danger',
        };
    }
}
