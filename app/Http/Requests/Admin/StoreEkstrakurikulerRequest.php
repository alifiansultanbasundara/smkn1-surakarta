<?php

namespace App\Http\Requests\Admin;

use App\Enums\TipePegawai;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEkstrakurikulerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);

        return [
            'nama' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            'pembina_id' => [
                'nullable',
                'integer',
                Rule::exists('pegawai', 'id')->where(fn ($q) => $q->where('tipe', TipePegawai::Guru->value)->whereNull('deleted_at')),
            ],
            'jadwal' => ['nullable', 'string', 'max:150'],
            'tempat' => ['nullable', 'string', 'max:100'],
            'kuota' => ['nullable', 'integer', 'min:1', 'max:500'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
            'is_active' => ['boolean'],
        ];
    }
}
