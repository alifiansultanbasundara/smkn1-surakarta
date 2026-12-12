<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BiodataController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $siswa->load(['riwayatKelas.kelas.jurusan', 'riwayatKelas.tahunAjaran']);

        return view('siswa.biodata', compact('siswa'));
    }
}
