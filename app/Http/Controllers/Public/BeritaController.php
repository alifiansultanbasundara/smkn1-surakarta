<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $beritaList = Berita::query()
            ->with('penulis')
            ->terbit()
            ->search($q)
            ->orderByDesc('terbit_pada')
            ->paginate((int) config('sekolah.pagination.berita_publik', 9))
            ->withQueryString();

        return view('public.berita.index', compact('beritaList', 'q'));
    }

    public function show(string $slug): View
    {
        $berita = Berita::query()
            ->with('penulis')
            ->terbit()
            ->where('slug', $slug)
            ->firstOrFail();

        $beritaLain = Berita::query()
            ->terbit()
            ->where('id', '!=', $berita->id)
            ->orderByDesc('terbit_pada')
            ->limit(3)
            ->get();

        return view('public.berita.show', compact('berita', 'beritaLain'));
    }
}
