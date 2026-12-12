<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\StatusPendaftaranEkskul;
use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\DaftarEkskulRequest;
use App\Models\Ekstrakurikuler;
use App\Models\PendaftaranEkskul;
use App\Models\TahunAjaran;
use App\Services\EkskulService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EkskulController extends Controller
{
    public function __construct(private EkskulService $ekskulService) {}

    public function index(Request $request): View
    {
        $siswa = $request->user()?->siswa;
        if (! $siswa) {
            return view('siswa.tanpa-profil');
        }

        $tahunAjaran = TahunAjaran::aktifSekarang();

        $ekskulList = Ekstrakurikuler::query()
            ->with('pembina')
            ->withCount([
                'pendaftaran as terisi_count' => fn ($q) => $q
                    ->where('status', StatusPendaftaranEkskul::Disetujui)
                    ->when($tahunAjaran, fn ($tq) => $tq->where('tahun_ajaran_id', $tahunAjaran->id)),
            ])
            ->aktif()
            ->orderBy('nama')
            ->get();

        $pendaftaranSaya = PendaftaranEkskul::query()
            ->with(['ekstrakurikuler.pembina', 'tahunAjaran'])
            ->where('siswa_id', $siswa->id)
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaran->id))
            ->latest('id')
            ->get();

        $pendaftaranMap = $pendaftaranSaya->keyBy('ekstrakurikuler_id');

        return view('siswa.ekskul.index', compact(
            'siswa',
            'tahunAjaran',
            'ekskulList',
            'pendaftaranSaya',
            'pendaftaranMap',
        ));
    }

    public function daftar(DaftarEkskulRequest $request, Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $siswa = $request->user()->siswa;
        if (! $siswa) {
            return back()->with('error', 'Profil siswa tidak ditemukan.');
        }

        try {
            $this->ekskulService->daftar($siswa, $ekstrakurikuler, $request->validated('alasan'));
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first() ?? 'Pendaftaran gagal.');
        }

        return redirect()->route('siswa.ekskul.index')
            ->with('success', "Pendaftaran ekstrakurikuler {$ekstrakurikuler->nama} berhasil dikirim (status: Menunggu).");
    }

    public function batalkan(PendaftaranEkskul $pendaftaran): RedirectResponse
    {
        Gate::authorize('batalkan', $pendaftaran);

        try {
            $this->ekskulService->batalkan($pendaftaran);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first() ?? 'Pembatalan gagal.');
        }

        return redirect()->route('siswa.ekskul.index')
            ->with('success', 'Pendaftaran ekstrakurikuler telah dibatalkan.');
    }
}
