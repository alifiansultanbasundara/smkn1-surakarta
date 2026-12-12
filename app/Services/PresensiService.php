<?php

namespace App\Services;

use App\Enums\StatusPresensi;
use App\Enums\StatusSiswa;
use App\Models\PenugasanMengajar;
use App\Models\PresensiDetail;
use App\Models\PresensiSesi;
use App\Models\RiwayatKelasSiswa;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PresensiService
{
    public function __construct(private BerkasService $berkasService) {}

    /**
     * Menyimpan sesi presensi beserta detail kehadiran tiap siswa kelas dalam transaksi.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int|string, UploadedFile>  $buktiFiles
     */
    public function simpanSesi(
        PenugasanMengajar $penugasan,
        User $pembuat,
        array $data,
        array $buktiFiles = [],
        ?PresensiSesi $sesi = null,
    ): PresensiSesi {
        $duplikat = PresensiSesi::query()
            ->where('penugasan_mengajar_id', $penugasan->id)
            ->whereDate('tanggal', $data['tanggal'])
            ->where('pertemuan_ke', (int) $data['pertemuan_ke'])
            ->when($sesi, fn ($q) => $q->where('id', '!=', $sesi->id))
            ->exists();

        if ($duplikat) {
            throw ValidationException::withMessages([
                'pertemuan_ke' => 'Sesi presensi pada tanggal dan pertemuan ke tersebut sudah dicatat.',
            ]);
        }

        $anggotaSahIds = RiwayatKelasSiswa::query()
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->pluck('siswa_id')
            ->all();

        $statusInput = $data['status'] ?? [];
        $catatanInput = $data['catatan'] ?? [];

        foreach ($statusInput as $siswaId => $statusNilai) {
            $siswaIdInt = (int) $siswaId;
            if (! in_array($siswaIdInt, $anggotaSahIds, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Terdapat siswa yang bukan anggota aktif kelas ini.',
                ]);
            }

            $statusEnum = StatusPresensi::from($statusNilai);
            if (! $statusEnum->bolehBukti() && isset($buktiFiles[$siswaId]) && $buktiFiles[$siswaId] instanceof UploadedFile) {
                throw ValidationException::withMessages([
                    "bukti.{$siswaId}" => 'Bukti surat hanya boleh diunggah untuk status Sakit atau Izin.',
                ]);
            }
        }

        $fileTersimpan = [];
        $fileLamaUntukHapus = [];

        try {
            $hasil = DB::transaction(function () use (
                $penugasan,
                $pembuat,
                $data,
                $sesi,
                $statusInput,
                $catatanInput,
                $buktiFiles,
                &$fileTersimpan,
                &$fileLamaUntukHapus,
            ): PresensiSesi {
                $record = $sesi ?? new PresensiSesi;
                $record->penugasan_mengajar_id = $penugasan->id;
                $record->tanggal = $data['tanggal'];
                $record->pertemuan_ke = (int) $data['pertemuan_ke'];
                $record->topik = $data['topik'] ?? null;
                if (! $sesi) {
                    $record->dibuat_oleh = $pembuat->id;
                }
                $record->save();

                foreach ($statusInput as $siswaId => $statusNilai) {
                    $siswaIdInt = (int) $siswaId;
                    $statusEnum = StatusPresensi::from($statusNilai);
                    $detailLama = PresensiDetail::query()
                        ->where('presensi_sesi_id', $record->id)
                        ->where('siswa_id', $siswaIdInt)
                        ->first();

                    $buktiPath = $detailLama?->bukti_path;
                    $buktiNama = $detailLama?->bukti_nama_asli;

                    if (! $statusEnum->bolehBukti()) {
                        if ($buktiPath) {
                            $fileLamaUntukHapus[] = $buktiPath;
                        }
                        $buktiPath = null;
                        $buktiNama = null;
                    } elseif (isset($buktiFiles[$siswaId]) && $buktiFiles[$siswaId] instanceof UploadedFile) {
                        $simpan = $this->berkasService->simpan($buktiFiles[$siswaId], 'bukti-presensi', 'private');
                        $fileTersimpan[] = $simpan['path'];
                        if ($buktiPath) {
                            $fileLamaUntukHapus[] = $buktiPath;
                        }
                        $buktiPath = $simpan['path'];
                        $buktiNama = $simpan['nama_asli'];
                    }

                    PresensiDetail::query()->updateOrCreate(
                        ['presensi_sesi_id' => $record->id, 'siswa_id' => $siswaIdInt],
                        [
                            'status' => $statusEnum,
                            'catatan' => $catatanInput[$siswaId] ?? null,
                            'bukti_path' => $buktiPath,
                            'bukti_nama_asli' => $buktiNama,
                        ]
                    );
                }

                return $record;
            });
        } catch (\Throwable $e) {
            foreach ($fileTersimpan as $path) {
                $this->berkasService->hapus($path, 'private');
            }
            throw $e;
        }

        foreach ($fileLamaUntukHapus as $path) {
            $this->berkasService->hapus($path, 'private');
        }

        return $hasil;
    }

    /**
     * Menghapus sesi presensi beserta seluruh file bukti di disk privat.
     */
    public function hapusSesi(PresensiSesi $sesi): void
    {
        $buktiPaths = $sesi->detail()->whereNotNull('bukti_path')->pluck('bukti_path')->all();

        $sesi->delete();

        foreach ($buktiPaths as $path) {
            $this->berkasService->hapus($path, 'private');
        }
    }

    /**
     * Menghitung rekap H/S/I/A dan persentase kehadiran siswa pada penugasan tertentu.
     *
     * @return array{total: int, hadir: int, sakit: int, izin: int, alpha: int, persentase: float}
     */
    public function rekapSiswa(Siswa $siswa, ?int $penugasanId = null): array
    {
        $query = PresensiDetail::query()->where('siswa_id', $siswa->id);
        if ($penugasanId !== null) {
            $query->whereHas('sesi', fn ($q) => $q->where('penugasan_mengajar_id', $penugasanId));
        }

        $details = $query->get();
        $total = $details->count();
        $hadir = $details->where('status', StatusPresensi::Hadir)->count();
        $sakit = $details->where('status', StatusPresensi::Sakit)->count();
        $izin = $details->where('status', StatusPresensi::Izin)->count();
        $alpha = $details->where('status', StatusPresensi::Alpha)->count();

        $persentase = $total > 0 ? round(($hadir / $total) * 100, 1) : 0.0;

        return compact('total', 'hadir', 'sakit', 'izin', 'alpha', 'persentase');
    }
}
