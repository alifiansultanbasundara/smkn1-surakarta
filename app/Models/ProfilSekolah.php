<?php

namespace App\Models;

use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolah';

    protected $fillable = [
        'label',
        'nilai',
        'urutan',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_published' => 'boolean',
        ];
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
            $q->where('label', 'like', '%'.$escaped.'%')
                ->orWhere('nilai', 'like', '%'.$escaped.'%');
        });
    }
}
