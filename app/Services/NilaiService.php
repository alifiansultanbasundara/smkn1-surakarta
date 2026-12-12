<?php

namespace App\Services;

use App\Enums\JenisNilai;
use App\Enums\StatusSiswa;
use App\Models\Nilai;
use App\Models\Pengaturan;
use App\Models\Penilaian;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NilaiService
{
    /**
     * Mengambil konfigurasi bobot nilai dari database atau config default.
     *
     * @return array<string, int>
     */
    public function bobotAktif(): array
    {
        return [
            JenisNilai::Tugas->value => (int) Pengaturan::ambil('bobot_tugas', config('sekolah.bobot_nilai.tugas', 20)),
            JenisNilai::UlanganHarian->value => (int) Pengaturan::ambil('bobot_ulangan_harian', config('sekolah.bobot_nilai.ulangan_harian', 20)),
            JenisNilai::Uts->value => (int) Pengaturan::ambil('bobot_uts', config('sekolah.bobot_nilai.uts', 30)),
            JenisNilai::Uas->value => (int) Pengaturan::ambil('bobot_uas', config('sekolah.bobot_nilai.uas', 30)),
        ];
    }

    public function kkmAktif(): float
    {
        return (float) Pengaturan::ambil('kkm', config('sekolah.kkm', 75));
    }

    public function tentukanPredikat(?float $nilaiAkhir): string
    {
        if ($nilaiAkhir === null) {
            return '-';
        }

        $skala = config('sekolah.predikat', ['A' => 90, 'B' => 80, 'C' => 70, 'D' => 0]);

        if ($nilaiAkhir >= (float) ($skala['A'] ?? 90)) {
            return 'A';
        }
        if ($nilaiAkhir >= (float) ($skala['B'] ?? 80)) {
            return 'B';
        }
        if ($nilaiAkhir >= (float) ($skala['C'] ?? 70)) {
            return 'C';
        }

        return 'D';
    }

    /**
     * Menghitung nilai akhir siswa pada satu penugasan mengajar secara terstruktur
     * (sekuens, perulangan, seleksi).
     *
     * @param  Collection<int, Nilai>|null  $nilaiTerload  Koleksi nilai opsional untuk menghindari query berulang
     * @return array{rata_per_jenis: array<string, ?float>, nilai_akhir: ?float, predikat: string, lulus_kkm: ?bool}
     */
    public function hitungNilaiAkhir(PenugasanMengajar $penugasan, Siswa $siswa, ?Collection $nilaiTerload = null): array
    {
        // 1. Sekuens: ambil bobot, KKM, dan seluruh skor siswa untuk penugasan ini
        $bobot = $this->bobotAktif();
        $kkm = $this->kkmAktif();

        $daftarNilai = $nilaiTerload ?? Nilai::query()
            ->with('penilaian')
            ->where('siswa_id', $siswa->id)
            ->whereHas('penilaian', fn ($q) => $q->where('penugasan_mengajar_id', $penugasan->id))
            ->get();

        $rataPerJenis = [];
        $totalTerbobot = 0.0;
        $totalBobotTerpakai = 0;

        // 2. Perulangan: hitung rata-rata untuk setiap JenisNilai
        foreach (JenisNilai::cases() as $jenis) {
            $skorJenis = $daftarNilai
                ->filter(fn (Nilai $n) => $n->penilaian->jenis === $jenis)
                ->pluck('skor')
                ->map(fn ($v) => (float) $v);

            // 3. Seleksi: jika jenis belum memiliki data, lewati dan jangan ikut dibobot
            if ($skorJenis->isEmpty()) {
                $rataPerJenis[$jenis->value] = null;

                continue;
            }

            $rata = round($skorJenis->avg(), 2);
            $rataPerJenis[$jenis->value] = $rata;

            $bobotJenis = $bobot[$jenis->value] ?? 0;
            $totalTerbobot += $rata * $bobotJenis;
            $totalBobotTerpakai += $bobotJenis;
        }

        // 4. Hitung rata-rata terbobot terhadap jenis yang tersedia
        $nilaiAkhir = $totalBobotTerpakai > 0
            ? round($totalTerbobot / $totalBobotTerpakai, 2)
            : null;

        // 5. Kembalikan ringkasan hasil
        return [
            'rata_per_jenis' => $rataPerJenis,
            'nilai_akhir' => $nilaiAkhir,
            'predikat' => $this->tentukanPredikat($nilaiAkhir),
            'lulus_kkm' => $nilaiAkhir !== null ? $nilaiAkhir >= $kkm : null,
        ];
    }

    /**
     * Menyimpan atau memperbarui satu penilaian beserta skor siswa kelas dalam transaksi.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpanPenilaian(
        PenugasanMengajar $penugasan,
        User $pembuat,
        array $data,
        ?Penilaian $penilaian = null,
    ): Penilaian {
        $jenis = JenisNilai::from($data['jenis']);
        $urutan = $jenis->isTunggal() ? 1 : (int) ($data['urutan'] ?? 1);

        $duplikat = Penilaian::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->where('jenis', $jenis->value)
            ->where('urutan', $urutan)
            ->when($penilaian, fn ($q) => $q->where('id', '!=', $penilaian->id))
            ->exists();

        if ($duplikat) {
            $pesan = $jenis->isTunggal()
                ? "Penilaian {$jenis->label()} untuk kelas ini sudah ada."
                : "Penilaian {$jenis->label()} ke-{$urutan} untuk kelas ini sudah ada.";

            throw ValidationException::withMessages(['jenis' => $pesan]);
        }

        // Daftar siswa sah yang saat ini terdaftar di kelas penugasan
        $anggotaSahIds = RiwayatKelasSiswa::query()
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->pluck('siswa_id')
            ->all();

        $skorInput = $data['skor'] ?? [];
        $catatanInput = $data['catatan'] ?? [];

        foreach (array_keys($skorInput) as $siswaId) {
            if (! in_array((int) $siswaId, $anggotaSahIds, true)) {
                throw ValidationException::withMessages([
                    'skor' => 'Terdapat siswa yang bukan anggota aktif kelas penugasan ini.',
                ]);
            }
        }

        return DB::transaction(function () use ($penugasan, $pembuat, $data, $jenis, $urutan, $penilaian, $skorInput, $catatanInput): Penilaian {
            $record = $penilaian ?? new Penilaian;
            $record->penugasan_mengajar_id = $penugasan->id;
            $record->jenis = $jenis;
            $record->urutan = $urutan;
            $record->judul = $data['judul'];
            $record->tanggal = $data['tanggal'];
            if (! $penilaian) {
                $record->dibuat_oleh = $pembuat->id;
            }
            $record->save();

            foreach ($skorInput as $siswaId => $nilai) {
                $siswaIdInt = (int) $siswaId;
                if ($nilai === null || $nilai === '') {
                    Nilai::query()
                        ->where('penilaian_id', $record->id)
                        ->where('siswa_id', $siswaIdInt)
                        ->delete();

                    continue;
                }

                Nilai::query()->updateOrCreate(
                    ['penilaian_id' => $record->id, 'siswa_id' => $siswaIdInt],
                    [
                        'skor' => round((float) $nilai, 2),
                        'catatan' => $catatanInput[$siswaId] ?? null,
                    ]
                );
            }

            return $record;
        });
    }
}
