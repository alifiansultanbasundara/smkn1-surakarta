<?php

namespace App\Models;

use App\Enums\TipeMateri;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'penugasan_mengajar_id',
        'judul',
        'deskripsi',
        'tipe',
        'file_path',
        'file_nama_asli',
        'file_mime',
        'file_ukuran',
        'url',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tipe' => TipeMateri::class,
            'file_ukuran' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function penugasanMengajar(): BelongsTo
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_mengajar_id');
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
