<?php

namespace App\Models;

use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MitraIndustri extends Model
{
    protected $table = 'mitra_industri';

    protected $fillable = [
        'nama',
        'bidang',
        'deskripsi',
        'website',
        'logo',
        'alamat',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function lowonganBkk(): HasMany
    {
        return $this->hasMany(LowonganBkk::class, 'mitra_industri_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $escaped = Helpers::escapeLike($term);

        return $query->where(function (Builder $q) use ($escaped): void {
            $q->where('nama', 'like', '%'.$escaped.'%')
                ->orWhere('bidang', 'like', '%'.$escaped.'%');
        });
    }
}
