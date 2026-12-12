<?php

namespace App\Models;

use App\Enums\StatusBerita;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Berita extends Model
{
    use SoftDeletes;

    protected $table = 'berita';

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'cover',
        'status',
        'terbit_pada',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusBerita::class,
            'terbit_pada' => 'datetime',
        ];
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function scopeTerbit(Builder $query): Builder
    {
        return $query->where('status', StatusBerita::Terbit)
            ->where(function (Builder $q): void {
                $q->whereNull('terbit_pada')
                    ->orWhere('terbit_pada', '<=', now());
            });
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
