<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\ProfilSekolah;
use App\Services\StatistikService;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(private StatistikService $statistikService) {}

    public function index(): View
    {
        $pengaturan = Pengaturan::semuaPeta();
        $statistik = $this->statistikService->ringkasanSekolah();
        $profilRows = ProfilSekolah::query()
            ->published()
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('public.profil', compact('pengaturan', 'statistik', 'profilRows'));
    }
}
