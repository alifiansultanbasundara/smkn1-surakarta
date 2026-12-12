<?php

namespace App\Models;

use App\Enums\StatusPendaftaranEkskul;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranEkskul extends Model
{
    protected $table = 'pendaftaran_ekskul';

    // status, catatan_admin, diproses_oleh, diproses_pada, siswa_id diset eksplisit lewat EkskulService
    protected $fillable = [
        'ekstrakurikuler_id',
        'tahun_ajaran_id',
        'alasan',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPendaftaranEkskul::class,
            'diproses_pada' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function ekstrakurikuler(): BelongsTo
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekstrakurikuler_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
