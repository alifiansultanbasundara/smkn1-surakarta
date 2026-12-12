<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJurusanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);
        $jurusanId = $this->route('jurusan')?->id;

        return [
            'kode' => ['required', 'string', 'max:10', Rule::unique('jurusan', 'kode')->ignore($jurusanId)],
            'nama' => ['required', 'string', 'max:150'],
            'singkatan' => ['required', 'string', 'max:20'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'is_published' => ['boolean'],
        ];
    }
}
