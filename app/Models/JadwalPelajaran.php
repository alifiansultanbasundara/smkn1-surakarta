<?php

namespace App\Models;

use App\Enums\HariSekolah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPelajaran extends Model
{
    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'penugasan_mengajar_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruang',
    ];

    protected function casts(): array
    {
        return [
            'hari' => HariSekolah::class,
        ];
    }

    public function penugasanMengajar(): BelongsTo
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_mengajar_id');
    }

    public function rentangJam(): string
    {
        return substr((string) $this->jam_mulai, 0, 5).' - '.substr((string) $this->jam_selesai, 0, 5);
    }
}
