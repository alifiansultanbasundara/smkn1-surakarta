<?php

namespace App\Http\Controllers\Public;

use App\Enums\TipeLowongan;
use App\Http\Controllers\Controller;
use App\Models\LowonganBkk;
use App\Models\MitraIndustri;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BkkController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tipe = $request->query('tipe');
        $validTipes = array_column(TipeLowongan::cases(), 'value');

        $lowonganList = LowonganBkk::query()
            ->with(['mitraIndustri', 'jurusan'])
            ->search($q)
            ->when(in_array($tipe, $validTipes, true), fn ($query) => $query->where('tipe', $tipe))
            ->orderByRaw("CASE WHEN status = 'buka' THEN 0 ELSE 1 END")
            ->latest('id')
            ->get();

        $mitraList = MitraIndustri::query()
            ->aktif()
            ->orderBy('nama')
            ->get();

        return view('public.bkk', compact('lowonganList', 'mitraList', 'q', 'tipe'));
    }
}
