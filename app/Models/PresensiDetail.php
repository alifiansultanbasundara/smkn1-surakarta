<?php

namespace App\Models;

use App\Enums\StatusPresensi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiDetail extends Model
{
    protected $table = 'presensi_detail';

    protected $fillable = [
        'presensi_sesi_id',
        'siswa_id',
        'status',
        'catatan',
        'bukti_path',
        'bukti_nama_asli',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPresensi::class,
        ];
    }

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(PresensiSesi::class, 'presensi_sesi_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
