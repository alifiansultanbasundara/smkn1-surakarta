<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';

    // skor, umpan_balik, dinilai_pada, siswa_id, dikumpulkan_pada, terlambat diset eksplisit lewat Service
    protected $fillable = [
        'tugas_id',
        'file_path',
        'file_nama_asli',
        'link',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'dikumpulkan_pada' => 'datetime',
            'terlambat' => 'boolean',
            'skor' => 'decimal:2',
            'dinilai_pada' => 'datetime',
        ];
    }

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function sudahDinilai(): bool
    {
        return $this->skor !== null;
    }

    public function apakahTerlambat(): bool
    {
        if (! $this->dikumpulkan_pada || ! $this->tugas?->batas_waktu) {
            return (bool) $this->terlambat;
        }

        return $this->dikumpulkan_pada->gt($this->tugas->batas_waktu);
    }
}
