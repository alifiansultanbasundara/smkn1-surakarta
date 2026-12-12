<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePegawaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.gambar_publik_kb', 2048);
        $pegawai = $this->route('pegawai');

        return [
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawai', 'nip')->ignore($pegawai?->id),
                Rule::unique('users', 'username')->ignore($pegawai?->user_id),
            ],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'tipe' => ['required', 'in:guru,karyawan'],
            'jabatan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'status_aktif' => ['boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
        ];
    }
}
