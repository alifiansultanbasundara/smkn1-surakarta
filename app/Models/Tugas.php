<?php

namespace App\Models;

use App\Enums\TipePengumpulan;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'penugasan_mengajar_id',
        'judul',
        'instruksi',
        'tipe_pengumpulan',
        'batas_waktu',
        'lampiran_path',
        'lampiran_nama_asli',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tipe_pengumpulan' => TipePengumpulan::class,
            'batas_waktu' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function penugasanMengajar(): BelongsTo
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_mengajar_id');
    }

    public function pengumpulan(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $escaped = Helpers::escapeLike($term);

        return $query->where('judul', 'like', '%'.$escaped.'%');
    }
}
