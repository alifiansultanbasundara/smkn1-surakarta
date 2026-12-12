<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Guru = 'guru';
    case Siswa = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Guru => 'Guru',
            self::Siswa => 'Siswa',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Admin => 'bg-danger',
            self::Guru => 'bg-primary',
            self::Siswa => 'bg-success',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Guru => 'guru.dashboard',
            self::Siswa => 'siswa.dashboard',
        };
    }
}
