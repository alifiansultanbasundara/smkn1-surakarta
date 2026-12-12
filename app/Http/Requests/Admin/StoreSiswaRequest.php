<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusSiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);
        $tahunMax = (int) date('Y');

        return [
            'nis' => ['required', 'string', 'max:20', 'unique:siswa,nis', 'unique:users,username'],
            'nisn' => ['nullable', 'digits:10', 'unique:siswa,nisn'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'nama_wali' => ['nullable', 'string', 'max:150'],
            'tahun_masuk' => ['required', 'integer', 'min:2000', "max:{$tahunMax}"],
            'status' => ['required', Rule::enum(StatusSiswa::class)],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
        ];
    }
}
