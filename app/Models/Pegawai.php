<?php

namespace App\Models;

use App\Enums\TipePegawai;
use App\Support\Helpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pegawai extends Model
{
    use SoftDeletes;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'tipe',
        'jabatan',
        'jenis_kelamin',
        'no_hp',
        'email',
        'status_aktif',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tipe' => TipePegawai::class,
            'status_aktif' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelasWali(): HasMany
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function penugasanMengajar(): HasMany
    {
        return $this->hasMany(PenugasanMengajar::class, 'pegawai_id');
    }

    public function ekstrakurikulerBinaan(): HasMany
    {
        return $this->hasMany(Ekstrakurikuler::class, 'pembina_id');
    }

    public function scopeGuru(Builder $query): Builder
    {
        return $query->where('tipe', TipePegawai::Guru);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $escaped = Helpers::escapeLike($term);

        return $query->where(function (Builder $q) use ($escaped): void {
            $q->where('nip', 'like', '%'.$escaped.'%')
                ->orWhere('nama_lengkap', 'like', '%'.$escaped.'%')
                ->orWhere('jabatan', 'like', '%'.$escaped.'%');
        });
    }
}
