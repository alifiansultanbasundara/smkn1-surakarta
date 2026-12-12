<?php

namespace App\Http\Controllers\Guru;

use App\Enums\HariSekolah;
use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Nilai;
use App\Models\PengumpulanTugas;
use App\Models\PenugasanMengajar;
use App\Models\PresensiSesi;
use App\Models\RiwayatKelasSiswa;
use App\Services\NilaiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private NilaiService $nilaiService) {}

    public function index(Request $request): View
    {
        $pegawai = $request->user()?->pegawai;
        if (! $pegawai) {
            return view('guru.tanpa-profil');
        }

        $penugasanList = PenugasanMengajar::query()
            ->with(['kelas.jurusan', 'mataPelajaran'])
            ->where('pegawai_id', $pegawai->id)
            ->get();

        $penugasanIds = $penugasanList->pluck('id');
        $kelasIds = $penugasanList->pluck('kelas_id')->unique();

        $totalSiswa = RiwayatKelasSiswa::query()
            ->whereIn('kelas_id', $kelasIds)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->distinct('siswa_id')
            ->count('siswa_id');

        $tugasMenungguNilai = PengumpulanTugas::query()
            ->whereNull('skor')
            ->whereHas('tugas', fn ($q) => $q->whereIn('penugasan_mengajar_id', $penugasanIds))
            ->count();

        $hariIni = HariSekolah::fromCarbonDayOfWeek(now()->dayOfWeekIso);
        $jadwalHariIni = collect();
        $presensiHariIniMap = [];

        if ($hariIni !== null && $penugasanIds->isNotEmpty()) {
            $jadwalHariIni = JadwalPelajaran::query()
                ->with(['penugasanMengajar.kelas', 'penugasanMengajar.mataPelajaran'])
                ->whereIn('penugasan_mengajar_id', $penugasanIds)
                ->where('hari', $hariIni->value)
                ->orderBy('jam_mulai')
                ->get();

            $presensiHariIniMap = PresensiSesi::query()
                ->whereIn('penugasan_mengajar_id', $penugasanIds)
                ->whereDate('tanggal', today())
                ->pluck('id', 'penugasan_mengajar_id')
                ->all();
        }

        // Data Chart.js: rata-rata nilai akhir per kelas yang diampu
        $chartLabels = [];
        $chartValues = [];

        $anggotaPerKelas = RiwayatKelasSiswa::query()
            ->with('siswa')
            ->whereIn('kelas_id', $kelasIds)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->get()
            ->groupBy('kelas_id');

        $nilaiSemua = Nilai::query()
            ->with('penilaian')
            ->whereHas('penilaian', fn ($q) => $q->whereIn('penugasan_mengajar_id', $penugasanIds))
            ->get()
            ->groupBy(fn (Nilai $n) => $n->penilaian->penugasan_mengajar_id.'|'.$n->siswa_id);

        foreach ($penugasanList as $pm) {
            $anggota = $anggotaPerKelas->get($pm->kelas_id, collect());
            $daftarNilaiAkhir = [];
            foreach ($anggota as $r) {
                if (! $r->siswa) {
                    continue;
                }
                $nilaiSiswa = $nilaiSemua->get($pm->id.'|'.$r->siswa->id, collect());
                $hasil = $this->nilaiService->hitungNilaiAkhir($pm, $r->siswa, $nilaiSiswa);
                if ($hasil['nilai_akhir'] !== null) {
                    $daftarNilaiAkhir[] = $hasil['nilai_akhir'];
                }
            }

            $chartLabels[] = $pm->kelas->nama.' - '.$pm->mataPelajaran->nama;
            $chartValues[] = ! empty($daftarNilaiAkhir)
                ? round(array_sum($daftarNilaiAkhir) / count($daftarNilaiAkhir), 2)
                : 0;
        }

        $chartRataKelas = [
            'type' => 'bar',
            'data' => [
                'labels' => $chartLabels,
                'datasets' => [[
                    'label' => 'Rata-rata Nilai Akhir',
                    'data' => $chartValues,
                    'backgroundColor' => '#1b3a6b',
                    'borderRadius' => 6,
                ]],
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true, 'max' => 100]],
            ],
        ];

        return view('guru.dashboard', [
            'jumlahKelas' => $kelasIds->count(),
            'jumlahMapel' => $penugasanList->pluck('mata_pelajaran_id')->unique()->count(),
            'totalSiswa' => $totalSiswa,
            'tugasMenungguNilai' => $tugasMenungguNilai,
            'hariIni' => $hariIni,
            'jadwalHariIni' => $jadwalHariIni,
            'presensiHariIniMap' => $presensiHariIniMap,
            'chartRataKelas' => $chartRataKelas,
        ]);
    }
}
