<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        $galeriList = Galeri::query()
            ->published()
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get();

        $kategoriList = $galeriList
            ->pluck('kategori')
            ->filter()
            ->unique()
            ->values();

        return view('public.galeri', compact('galeriList', 'kategoriList'));
    }
}
