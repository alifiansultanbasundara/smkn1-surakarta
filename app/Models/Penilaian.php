<?php

namespace App\Models;

use App\Enums\JenisNilai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'penugasan_mengajar_id',
        'jenis',
        'urutan',
        'judul',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisNilai::class,
            'urutan' => 'integer',
            'tanggal' => 'date',
        ];
    }

    public function penugasanMengajar(): BelongsTo
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_mengajar_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'penilaian_id');
    }
}
