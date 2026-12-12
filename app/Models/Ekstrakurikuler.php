<?php

namespace App\Models;

use App\Enums\StatusPendaftaranEkskul;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikuler';

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'pembina_id',
        'jadwal',
        'tempat',
        'kuota',
        'gambar',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pembina_id');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(PendaftaranEkskul::class, 'ekstrakurikuler_id');
    }

    public function pendaftaranDisetujuiAktif(): HasMany
    {
        $taAktif = TahunAjaran::aktifSekarang();

        return $this->hasMany(PendaftaranEkskul::class, 'ekstrakurikuler_id')
            ->where('status', StatusPendaftaranEkskul::Disetujui)
            ->when($taAktif, fn (Builder $q) => $q->where('tahun_ajaran_id', $taAktif->id));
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

        return $query->where('nama', 'like', '%'.$escaped.'%');
    }
}
