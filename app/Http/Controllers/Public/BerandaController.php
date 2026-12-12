<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Jurusan;
use App\Models\LowonganBkk;
use App\Models\Pengaturan;
use App\Services\StatistikService;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __construct(private StatistikService $statistikService) {}

    public function index(): View
    {
        $statistik = $this->statistikService->ringkasanSekolah();
        $pengaturan = Pengaturan::semuaPeta();

        $beritaTerbaru = Berita::query()
            ->terbit()
            ->orderByDesc('terbit_pada')
            ->limit((int) config('sekolah.beranda.berita_terbaru', 3))
            ->get();

        $galeriPilihan = Galeri::query()
            ->published()
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->limit((int) config('sekolah.beranda.galeri_pilihan', 6))
            ->get();

        $jurusanList = Jurusan::query()
            ->published()
            ->orderBy('nama')
            ->get();

        $lowonganTerbaru = LowonganBkk::query()
            ->with(['mitraIndustri', 'jurusan'])
            ->terbuka()
            ->latest('id')
            ->limit((int) config('sekolah.beranda.lowongan_terbaru', 3))
            ->get();

        return view('public.beranda', compact(
            'statistik',
            'pengaturan',
            'beritaTerbaru',
            'galeriPilihan',
            'jurusanList',
            'lowonganTerbaru',
        ));
    }
}
