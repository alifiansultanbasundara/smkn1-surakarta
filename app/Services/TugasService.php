<?php

namespace App\Services;

use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class TugasService
{
    public function __construct(private BerkasService $berkasService) {}

    /**
     * Mengirim atau memperbarui pengumpulan tugas siswa selama belum dinilai.
     *
     * @param  array<string, mixed>  $data
     */
    public function kumpulkan(Tugas $tugas, Siswa $siswa, array $data, ?UploadedFile $file = null): PengumpulanTugas
    {
        $pengumpulan = PengumpulanTugas::query()->firstOrNew([
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswa->id,
        ]);

        if ($pengumpulan->exists && $pengumpulan->sudahDinilai()) {
            throw ValidationException::withMessages([
                'tugas' => 'Tugas sudah dinilai oleh guru dan tidak dapat dikirim ulang.',
            ]);
        }

        $fileLama = $pengumpulan->file_path;
        $fileBaru = $fileLama;
        $namaBaru = $pengumpulan->file_nama_asli;

        if ($file !== null) {
            $simpan = $this->berkasService->simpan($file, 'tugas/pengumpulan', 'private');
            $fileBaru = $simpan['path'];
            $namaBaru = $simpan['nama_asli'];
        }

        $sekarang = now();

        $pengumpulan->tugas_id = $tugas->id;
        $pengumpulan->siswa_id = $siswa->id;
        $pengumpulan->file_path = $fileBaru;
        $pengumpulan->file_nama_asli = $namaBaru;
        $pengumpulan->link = $data['link'] ?? $pengumpulan->link;
        $pengumpulan->catatan = $data['catatan'] ?? null;
        $pengumpulan->dikumpulkan_pada = $sekarang;
        $pengumpulan->terlambat = $sekarang->gt($tugas->batas_waktu);
        $pengumpulan->save();

        if ($file !== null && $fileLama && $fileLama !== $fileBaru) {
            $this->berkasService->hapus($fileLama, 'private');
        }

        return $pengumpulan;
    }

    /**
     * Memberi nilai atau membuka kembali (jika skor null) pengumpulan tugas siswa.
     */
    public function nilaiPengumpulan(PengumpulanTugas $pengumpulan, ?float $skor, ?string $umpanBalik = null): void
    {
        $pengumpulan->skor = $skor !== null ? round($skor, 2) : null;
        $pengumpulan->umpan_balik = $umpanBalik;
        $pengumpulan->dinilai_pada = $skor !== null ? now() : null;
        $pengumpulan->save();
    }

    /**
     * Menghapus pengumpulan siswa sebelum dinilai.
     */
    public function tarikPengumpulan(PengumpulanTugas $pengumpulan): void
    {
        if ($pengumpulan->sudahDinilai()) {
            throw ValidationException::withMessages([
                'tugas' => 'Pengumpulan yang sudah dinilai tidak dapat ditarik kembali.',
            ]);
        }

        $fileLama = $pengumpulan->file_path;
        $pengumpulan->delete();
        $this->berkasService->hapus($fileLama, 'private');
    }
}
