<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenugasanMengajar extends Model
{
    protected $table = 'penugasan_mengajar';

    protected $fillable = [
        'pegawai_id',
        'kelas_id',
        'mata_pelajaran_id',
        'jam_per_minggu',
    ];

    protected function casts(): array
    {
        return [
            'jam_per_minggu' => 'integer',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'penugasan_mengajar_id')
            ->orderBy('hari')
            ->orderBy('jam_mulai');
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'penugasan_mengajar_id');
    }

    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'penugasan_mengajar_id');
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'penugasan_mengajar_id');
    }

    public function presensiSesi(): HasMany
    {
        return $this->hasMany(PresensiSesi::class, 'penugasan_mengajar_id');
    }
}
