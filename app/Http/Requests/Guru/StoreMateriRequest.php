<?php

namespace App\Http\Requests\Guru;

use App\Enums\TipeMateri;
use App\Rules\UrlHttps;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMateriRequest extends FormRequest
{
    public function authorize(): bool
    {
        $penugasan = $this->route('penugasan');

        return $penugasan && ($this->user()?->can('kelola', $penugasan) ?? false);
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.materi_kb', 10240);
        $isFile = $this->input('tipe') === TipeMateri::File->value;
        $materi = $this->route('materi');
        $butuhFile = $isFile && (! $materi || ! $materi->file_path);

        return [
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'tipe' => ['required', Rule::enum(TipeMateri::class)],
            'file_materi' => [
                $butuhFile ? 'required' : 'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png',
                "max:{$maxKb}",
            ],
            'url' => [$isFile ? 'nullable' : 'required', 'string', 'max:500', new UrlHttps],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'file_materi.required' => 'Berkas materi wajib diunggah untuk tipe file.',
            'file_materi.mimes' => 'Format berkas harus pdf, doc, docx, ppt, pptx, xls, xlsx, zip, jpg, atau png.',
            'file_materi.max' => 'Ukuran berkas materi maksimal 10 MB.',
            'url.required' => 'Tautan URL wajib diisi untuk tipe link.',
        ];
    }
}
