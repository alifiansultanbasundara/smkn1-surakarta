<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'nilai',
        'deskripsi',
    ];

    /**
     * Mengambil nilai pengaturan dari DB atau fallback ke nilai default.
     */
    public static function ambil(string $kunci, mixed $default = null): mixed
    {
        $row = self::query()->where('kunci', $kunci)->first();

        return $row?->nilai ?? $default;
    }

    /**
     * Mengambil seluruh pengaturan sebagai array asosiatif [kunci => nilai].
     *
     * @return array<string, ?string>
     */
    public static function semuaPeta(): array
    {
        return self::query()->pluck('nilai', 'kunci')->all();
    }
}
