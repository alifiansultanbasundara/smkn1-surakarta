<?php

namespace App\Http\Requests\Admin;

use App\Enums\TipeGaleri;
use App\Rules\YoutubeUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);
        $isFoto = $this->input('tipe') === TipeGaleri::Foto->value;

        return [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:300'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'tipe' => ['required', Rule::enum(TipeGaleri::class)],
            'file_foto' => [$isFoto ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'youtube_url' => [$isFoto ? 'nullable' : 'required', 'string', 'max:255', new YoutubeUrl],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'file_foto.required' => 'File foto wajib diunggah untuk galeri tipe foto.',
            'file_foto.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'youtube_url.required' => 'Tautan atau ID YouTube wajib diisi untuk galeri tipe video.',
        ];
    }
}
