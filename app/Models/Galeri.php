<?php

namespace App\Models;

use App\Enums\TipeGaleri;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'tipe',
        'file_path',
        'youtube_id',
        'urutan',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tipe' => TipeGaleri::class,
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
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

        return $query->where(function (Builder $q) use ($escaped): void {
            $q->where('judul', 'like', '%'.$escaped.'%')
                ->orWhere('kategori', 'like', '%'.$escaped.'%');
        });
    }
}
