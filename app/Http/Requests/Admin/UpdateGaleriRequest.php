<?php

namespace App\Http\Requests\Admin;

use App\Enums\TipeGaleri;
use App\Rules\YoutubeUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);
        $galeri = $this->route('galeri');
        $isFoto = $this->input('tipe') === TipeGaleri::Foto->value;
        $butuhFotoBaru = $isFoto && (! $galeri || ! $galeri->file_path);

        return [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:300'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'tipe' => ['required', Rule::enum(TipeGaleri::class)],
            'file_foto' => [$butuhFotoBaru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'youtube_url' => [$isFoto ? 'nullable' : 'required', 'string', 'max:255', new YoutubeUrl],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['boolean'],
        ];
    }
}
