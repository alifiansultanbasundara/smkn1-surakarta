<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\HariSekolah;
use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Nilai;
use App\Models\PendaftaranEkskul;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanMengajar;
use App\Models\Tugas;
use App\Services\NilaiService;
use App\Services\PresensiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private NilaiService $nilaiService,
        private PresensiService $presensiService,
    ) {}

    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $siswa->load(['riwayatKelasAktif.kelas.jurusan', 'riwayatKelasAktif.tahunAjaran']);
        $kelasAktif = $siswa->riwayatKelasAktif?->kelas;

        $rekapPresensi = $this->presensiService->rekapSiswa($siswa);
        $hariIni = HariSekolah::fromCarbonDayOfWeek(now()->dayOfWeekIso);

        $jadwalHariIni = collect();
        $tugasMendekati = collect();
        $tugasBelumCount = 0;
        $rataNilaiAkhir = null;
        $chartMapelLabels = [];
        $chartMapelNilai = [];

        if ($kelasAktif) {
            $penugasanList = PenugasanMengajar::query()
                ->with(['mataPelajaran', 'pegawai'])
                ->where('kelas_id', $kelasAktif->id)
                ->get();

            $penugasanIds = $penugasanList->pluck('id');

            if ($hariIni !== null && $penugasanIds->isNotEmpty()) {
                $jadwalHariIni = JadwalPelajaran::query()
                    ->with(['penugasanMengajar.mataPelajaran', 'penugasanMengajar.pegawai'])
                    ->whereIn('penugasan_mengajar_id', $penugasanIds)
                    ->where('hari', $hariIni->value)
                    ->orderBy('jam_mulai')
                    ->get();
            }

            $tugasSudahIds = PengumpulanTugas::query()
                ->where('siswa_id', $siswa->id)
                ->pluck('tugas_id');

            $tugasBelumQuery = Tugas::query()
                ->with(['penugasanMengajar.mataPelajaran'])
                ->published()
                ->whereIn('penugasan_mengajar_id', $penugasanIds)
                ->whereNotIn('id', $tugasSudahIds);

            $tugasBelumCount = (clone $tugasBelumQuery)->count();
            $tugasMendekati = (clone $tugasBelumQuery)
                ->orderBy('batas_waktu')
                ->limit(5)
                ->get();

            $nilaiSemua = Nilai::query()
                ->with('penilaian')
                ->where('siswa_id', $siswa->id)
                ->whereHas('penilaian', fn ($q) => $q->whereIn('penugasan_mengajar_id', $penugasanIds))
                ->get()
                ->groupBy(fn (Nilai $n) => $n->penilaian->penugasan_mengajar_id);

            $nilaiAkhirList = [];
            foreach ($penugasanList as $pm) {
                $hasil = $this->nilaiService->hitungNilaiAkhir($pm, $siswa, $nilaiSemua->get($pm->id, collect()));
                $chartMapelLabels[] = $pm->mataPelajaran->nama;
                $chartMapelNilai[] = $hasil['nilai_akhir'] ?? 0;
                if ($hasil['nilai_akhir'] !== null) {
                    $nilaiAkhirList[] = $hasil['nilai_akhir'];
                }
            }

            if (! empty($nilaiAkhirList)) {
                $rataNilaiAkhir = round(array_sum($nilaiAkhirList) / count($nilaiAkhirList), 2);
            }
        }

        $ekskulTerakhir = PendaftaranEkskul::query()
            ->with('ekstrakurikuler')
            ->where('siswa_id', $siswa->id)
            ->latest('id')
            ->first();

        $chartNilaiMapel = [
            'type' => 'bar',
            'data' => [
                'labels' => $chartMapelLabels,
                'datasets' => [[
                    'label' => 'Nilai Akhir',
                    'data' => $chartMapelNilai,
                    'backgroundColor' => '#1b3a6b',
                    'borderRadius' => 6,
                ]],
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true, 'max' => 100]],
            ],
        ];

        $chartPresensi = [
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Hadir', 'Sakit', 'Izin', 'Alpha'],
                'datasets' => [[
                    'data' => [
                        $rekapPresensi['hadir'],
                        $rekapPresensi['sakit'],
                        $rekapPresensi['izin'],
                        $rekapPresensi['alpha'],
                    ],
                    'backgroundColor' => ['#198754', '#0dcaf0', '#ffc107', '#dc3545'],
                ]],
            ],
        ];

        return view('siswa.dashboard', compact(
            'siswa',
            'kelasAktif',
            'rataNilaiAkhir',
            'rekapPresensi',
            'tugasBelumCount',
            'hariIni',
            'jadwalHariIni',
            'tugasMendekati',
            'ekskulTerakhir',
            'chartNilaiMapel',
            'chartPresensi',
        ));
    }
}
