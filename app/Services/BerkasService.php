<?php

namespace App\Services;

use App\Support\Helpers;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerkasService
{
    /**
     * Menyimpan file unggahan ke disk target dengan nama hash aman.
     *
     * @return array{path: string, nama_asli: string, mime: ?string, ukuran: int}
     */
    public function simpan(UploadedFile $file, string $folder, string $disk = 'private'): array
    {
        $path = Storage::disk($disk)->putFile($folder, $file);

        return [
            'path' => $path,
            'nama_asli' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'ukuran' => (int) $file->getSize(),
        ];
    }

    /**
     * Menghapus file fisik dengan aman bila ada di disk.
     */
    public function hapus(?string $path, string $disk = 'private'): void
    {
        if (! $path) {
            return;
        }

        // Jangan hapus gambar seed bersama jika tidak sengaja dipanggil pada penggantian record non-seed
        if ($disk === 'public' && str_starts_with($path, 'seed/')) {
            return;
        }

        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * Mengunduh file privat dengan membersihkan nama file unduhan.
     */
    public function unduhPrivat(string $path, string $namaAsli): StreamedResponse
    {
        if (! Storage::disk('private')->exists($path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        $namaAman = Helpers::bersihkanNamaUnduhan($namaAsli);

        return Storage::disk('private')->download($path, $namaAman);
    }
}
