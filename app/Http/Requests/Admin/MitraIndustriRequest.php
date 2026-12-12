<?php

namespace App\Http\Requests\Admin;

use App\Rules\UrlHttps;
use Illuminate\Foundation\Http\FormRequest;

class MitraIndustriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);

        return [
            'nama' => ['required', 'string', 'max:150'],
            'bidang' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'website' => ['nullable', 'string', 'max:255', new UrlHttps],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'alamat' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }
}
