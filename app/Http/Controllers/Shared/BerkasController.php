<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\PresensiDetail;
use App\Models\Tugas;
use App\Services\BerkasService;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerkasController extends Controller
{
    public function __construct(private BerkasService $berkasService) {}

    public function materi(Materi $materi): StreamedResponse
    {
        Gate::authorize('view', $materi);

        if (! $materi->file_path) {
            abort(404, 'Berkas materi tidak tersedia.');
        }

        return $this->berkasService->unduhPrivat(
            $materi->file_path,
            $materi->file_nama_asli ?: basename($materi->file_path)
        );
    }

    public function tugasLampiran(Tugas $tugas): StreamedResponse
    {
        Gate::authorize('view', $tugas);

        if (! $tugas->lampiran_path) {
            abort(404, 'Lampiran tugas tidak tersedia.');
        }

        return $this->berkasService->unduhPrivat(
            $tugas->lampiran_path,
            $tugas->lampiran_nama_asli ?: basename($tugas->lampiran_path)
        );
    }

    public function pengumpulanTugas(PengumpulanTugas $pengumpulan): StreamedResponse
    {
        Gate::authorize('view', $pengumpulan);

        if (! $pengumpulan->file_path) {
            abort(404, 'Berkas pengumpulan tidak tersedia.');
        }

        return $this->berkasService->unduhPrivat(
            $pengumpulan->file_path,
            $pengumpulan->file_nama_asli ?: basename($pengumpulan->file_path)
        );
    }

    public function buktiPresensi(PresensiDetail $detail): StreamedResponse
    {
        Gate::authorize('view', $detail);

        if (! $detail->bukti_path) {
            abort(404, 'Bukti presensi tidak tersedia.');
        }

        return $this->berkasService->unduhPrivat(
            $detail->bukti_path,
            $detail->bukti_nama_asli ?: basename($detail->bukti_path)
        );
    }
}
