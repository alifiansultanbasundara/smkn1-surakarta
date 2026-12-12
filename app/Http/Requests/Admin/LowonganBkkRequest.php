<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusLowongan;
use App\Enums\TipeLowongan;
use App\Rules\KontakAtauLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LowonganBkkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'mitra_industri_id' => ['nullable', 'integer', 'exists:mitra_industri,id'],
            'jurusan_id' => ['nullable', 'integer', 'exists:jurusan,id'],
            'judul' => ['required', 'string', 'max:200'],
            'tipe' => ['required', Rule::enum(TipeLowongan::class)],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'kualifikasi' => ['nullable', 'string', 'max:3000'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'batas_pendaftaran' => ['nullable', 'date'],
            'kontak_atau_link' => ['nullable', 'string', 'max:255', new KontakAtauLink],
            'status' => ['required', Rule::enum(StatusLowongan::class)],
        ];
    }
}
