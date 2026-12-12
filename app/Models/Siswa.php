<?php

namespace App\Models;

use App\Enums\StatusSiswa;
use App\Support\Helpers;
use Database\Factories\SiswaFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    /** @use HasFactory<SiswaFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'siswa';

    protected $fillable = [
        'nis',
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'nama_wali',
        'tahun_masuk',
        'status',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tahun_masuk' => 'integer',
            'status' => StatusSiswa::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function riwayatKelas(): HasMany
    {
        return $this->hasMany(RiwayatKelasSiswa::class, 'siswa_id')
            ->orderByDesc('is_current')
            ->orderByDesc('tanggal_mulai');
    }

    public function riwayatKelasAktif(): HasOne
    {
        return $this->hasOne(RiwayatKelasSiswa::class, 'siswa_id')
            ->where('is_current', true);
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    public function pengumpulanTugas(): HasMany
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id');
    }

    public function presensiDetail(): HasMany
    {
        return $this->hasMany(PresensiDetail::class, 'siswa_id');
    }

    public function pendaftaranEkskul(): HasMany
    {
        return $this->hasMany(PendaftaranEkskul::class, 'siswa_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', StatusSiswa::Aktif);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $escaped = Helpers::escapeLike($term);

        return $query->where(function (Builder $q) use ($escaped): void {
            $q->where('nis', 'like', '%'.$escaped.'%')
                ->orWhere('nisn', 'like', '%'.$escaped.'%')
                ->orWhere('nama_lengkap', 'like', '%'.$escaped.'%');
        });
    }

    public function kelasAktif(): ?Kelas
    {
        return $this->riwayatKelasAktif?->kelas;
    }
}
