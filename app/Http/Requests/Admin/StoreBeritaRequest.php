<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusBerita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBeritaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);

        return [
            'judul' => ['required', 'string', 'max:200'],
            'ringkasan' => ['required', 'string', 'max:300'],
            'isi' => ['required', 'string', 'max:20000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'status' => ['required', Rule::enum(StatusBerita::class)],
            'terbit_pada' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.image' => 'Cover harus berupa file gambar yang valid.',
            'cover.mimes' => 'Format gambar cover harus jpg, jpeg, png, atau webp.',
            'cover.max' => 'Ukuran gambar cover maksimal 2 MB.',
        ];
    }
}
