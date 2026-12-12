<?php

namespace App\Models;

use App\Enums\Semester;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';

    protected $fillable = [
        'nama',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'semester' => Semester::class,
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'tahun_ajaran_id');
    }

    public function riwayatKelasSiswa(): HasMany
    {
        return $this->hasMany(RiwayatKelasSiswa::class, 'tahun_ajaran_id');
    }

    public function pendaftaranEkskul(): HasMany
    {
        return $this->hasMany(PendaftaranEkskul::class, 'tahun_ajaran_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function aktifSekarang(): ?self
    {
        return self::query()->aktif()->first();
    }

    public function labelLengkap(): string
    {
        return $this->nama.' ('.$this->semester->label().')';
    }
}
