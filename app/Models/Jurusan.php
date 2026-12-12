<?php

namespace App\Models;

use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jurusan extends Model
{
    use SoftDeletes;

    protected $table = 'jurusan';

    protected $fillable = [
        'kode',
        'nama',
        'singkatan',
        'deskripsi',
        'gambar',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'jurusan_id');
    }

    public function mataPelajaran(): HasMany
    {
        return $this->hasMany(MataPelajaran::class, 'jurusan_id');
    }

    public function lowonganBkk(): HasMany
    {
        return $this->hasMany(LowonganBkk::class, 'jurusan_id');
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
            $q->where('kode', 'like', '%'.$escaped.'%')
                ->orWhere('nama', 'like', '%'.$escaped.'%')
                ->orWhere('singkatan', 'like', '%'.$escaped.'%');
        });
    }
}
