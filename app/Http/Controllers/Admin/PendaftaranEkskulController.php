<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPendaftaranEkskul;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TolakPendaftaranEkskulRequest;
use App\Models\Ekstrakurikuler;
use App\Models\PendaftaranEkskul;
use App\Services\EkskulService;
use App\Support\Helpers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PendaftaranEkskulController extends Controller
{
    public function __construct(private EkskulService $ekskulService) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status', StatusPendaftaranEkskul::Menunggu->value);
        $ekskulId = $request->query('ekstrakurikuler_id');
        $validStatus = array_column(StatusPendaftaranEkskul::cases(), 'value');

        $pendaftaranList = PendaftaranEkskul::query()
            ->with(['siswa.riwayatKelasAktif.kelas', 'ekstrakurikuler', 'tahunAjaran', 'pemroses'])
            ->when(in_array($status, $validStatus, true), fn ($query) => $query->where('status', $status))
            ->when($ekskulId, fn ($query) => $query->where('ekstrakurikuler_id', (int) $ekskulId))
            ->when($q !== '', fn ($query) => $query->whereHas('siswa', fn ($sq) => $sq->where('nama_lengkap', 'like', '%'.Helpers::escapeLike($q).'%')))
            ->latest('id')
            ->paginate((int) config('sekolah.pagination.admin', 15))
            ->withQueryString();

        $ekskulList = Ekstrakurikuler::query()->orderBy('nama')->pluck('nama', 'id');

        return view('admin.pendaftaran-ekskul.index', compact('pendaftaranList', 'ekskulList', 'q', 'status', 'ekskulId'));
    }

    public function setujui(Request $request, PendaftaranEkskul $pendaftaranEkskul): RedirectResponse
    {
        try {
            $this->ekskulService->setujui($pendaftaranEkskul, $request->user());
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first() ?? 'Pendaftaran gagal disetujui.');
        }

        return back()->with('success', 'Pendaftaran ekstrakurikuler berhasil disetujui.');
    }

    public function tolak(TolakPendaftaranEkskulRequest $request, PendaftaranEkskul $pendaftaranEkskul): RedirectResponse
    {
        try {
            $this->ekskulService->tolak(
                $pendaftaranEkskul,
                $request->user(),
                $request->validated('catatan_admin')
            );
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first() ?? 'Pendaftaran gagal ditolak.');
        }

        return back()->with('success', 'Pendaftaran ekstrakurikuler telah ditolak.');
    }
}
