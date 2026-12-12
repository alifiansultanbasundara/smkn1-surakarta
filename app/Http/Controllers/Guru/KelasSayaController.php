<?php

namespace App\Http\Controllers\Guru;

use App\Enums\StatusSiswa;
use App\Http\Controllers\Controller;
use App\Models\PenugasanMengajar;
use App\Models\RiwayatKelasSiswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasSayaController extends Controller
{
    public function index(Request $request): View
    {
        $pegawai = $request->user()?->pegawai;
        if (! $pegawai) {
            return view('guru.tanpa-profil');
        }

        $penugasanList = PenugasanMengajar::query()
            ->with(['kelas.jurusan', 'mataPelajaran', 'jadwalPelajaran'])
            ->withCount(['penilaian', 'materi', 'tugas', 'presensiSesi'])
            ->where('pegawai_id', $pegawai->id)
            ->orderBy('kelas_id')
            ->get();

        $jumlahSiswaPerKelas = RiwayatKelasSiswa::query()
            ->whereIn('kelas_id', $penugasanList->pluck('kelas_id')->unique())
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->selectRaw('kelas_id, COUNT(*) as total')
            ->groupBy('kelas_id')
            ->pluck('total', 'kelas_id');

        return view('guru.kelas-saya.index', compact('penugasanList', 'jumlahSiswaPerKelas'));
    }

    public function show(Request $request, PenugasanMengajar $penugasan): View
    {
        $pegawai = $request->user()?->pegawai;
        if (! $pegawai || $penugasan->pegawai_id !== $pegawai->id) {
            abort(404);
        }

        $penugasan->load([
            'kelas.jurusan',
            'kelas.tahunAjaran',
            'mataPelajaran',
            'jadwalPelajaran',
        ]);

        $anggotaSiswa = RiwayatKelasSiswa::query()
            ->with('siswa')
            ->where('kelas_id', $penugasan->kelas_id)
            ->where('is_current', true)
            ->whereHas('siswa', fn ($q) => $q->where('status', StatusSiswa::Aktif))
            ->get()
            ->sortBy(fn (RiwayatKelasSiswa $r) => $r->siswa?->nama_lengkap)
            ->values();

        return view('guru.kelas-saya.show', compact('penugasan', 'anggotaSiswa'));
    }
}
