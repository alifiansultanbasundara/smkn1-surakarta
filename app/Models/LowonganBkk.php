<?php

namespace App\Models;

use App\Enums\StatusLowongan;
use App\Enums\TipeLowongan;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LowonganBkk extends Model
{
    use SoftDeletes;

    protected $table = 'lowongan_bkk';

    protected $fillable = [
        'mitra_industri_id',
        'jurusan_id',
        'judul',
        'tipe',
        'deskripsi',
        'kualifikasi',
        'lokasi',
        'batas_pendaftaran',
        'kontak_atau_link',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tipe' => TipeLowongan::class,
            'batas_pendaftaran' => 'date',
            'status' => StatusLowongan::class,
        ];
    }

    public function mitraIndustri(): BelongsTo
    {
        return $this->belongsTo(MitraIndustri::class, 'mitra_industri_id');
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function scopeTerbuka(Builder $query): Builder
    {
        return $query->where('status', StatusLowongan::Buka)
            ->where(function (Builder $q): void {
                $q->whereNull('batas_pendaftaran')
                    ->orWhere('batas_pendaftaran', '>=', today());
            });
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
                ->orWhere('lokasi', 'like', '%'.$escaped.'%');
        });
    }

    public function statusEfektif(): StatusLowongan
    {
        if ($this->status === StatusLowongan::Tutup) {
            return StatusLowongan::Tutup;
        }

        if ($this->batas_pendaftaran && $this->batas_pendaftaran->lt(today())) {
            return StatusLowongan::Tutup;
        }

        return StatusLowongan::Buka;
    }
}
