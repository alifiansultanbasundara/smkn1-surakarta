<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPendaftaranEkskul;
use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\PendaftaranEkskul;
use App\Models\PenugasanMengajar;
use App\Models\Siswa;
use App\Services\StatistikService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private StatistikService $statistikService) {}

    public function index(): View
    {
        $statistik = $this->statistikService->ringkasanSekolah();
        $jurusanChartData = $this->statistikService->siswaPerJurusan();

        $chartJurusan = [
            'type' => 'bar',
            'data' => [
                'labels' => $jurusanChartData['labels'],
                'datasets' => [[
                    'label' => 'Siswa Aktif',
                    'data' => $jurusanChartData['counts'],
                    'backgroundColor' => '#1b3a6b',
                    'borderRadius' => 6,
                ]],
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => false]],
                'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
            ],
        ];

        $chartGender = [
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Laki-laki', 'Perempuan'],
                'datasets' => [[
                    'data' => [$statistik['siswa_laki'], $statistik['siswa_perempuan']],
                    'backgroundColor' => ['#1b3a6b', '#e9a820'],
                ]],
            ],
        ];

        $ekskulMenunggu = PendaftaranEkskul::query()
            ->with(['siswa.riwayatKelasAktif.kelas', 'ekstrakurikuler'])
            ->where('status', StatusPendaftaranEkskul::Menunggu)
            ->latest('id')
            ->limit(5)
            ->get();

        $beritaTerbaru = Berita::query()
            ->latest('id')
            ->limit(5)
            ->get();

        $siswaTanpaKelasCount = Siswa::query()
            ->where('status', StatusSiswa::Aktif)
            ->whereDoesntHave('riwayatKelasAktif')
            ->count();

        $penugasanTanpaJadwalCount = PenugasanMengajar::query()
            ->whereDoesntHave('jadwalPelajaran')
            ->count();

        return view('admin.dashboard', compact(
            'statistik',
            'chartJurusan',
            'chartGender',
            'ekskulMenunggu',
            'beritaTerbaru',
            'siswaTanpaKelasCount',
            'penugasanTanpaJadwalCount',
        ));
    }
}
