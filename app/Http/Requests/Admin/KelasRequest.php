<?php

namespace App\Http\Requests\Admin;

use App\Enums\TipePegawai;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $kelasId = $this->route('kela')?->id;

        return [
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'jurusan_id' => ['required', 'integer', 'exists:jurusan,id'],
            'tingkat' => ['required', 'integer', 'in:10,11,12'],
            'nama' => [
                'required',
                'string',
                'max:30',
                Rule::unique('kelas', 'nama')
                    ->where(fn ($q) => $q->where('tahun_ajaran_id', $this->input('tahun_ajaran_id')))
                    ->ignore($kelasId),
            ],
            'wali_kelas_id' => [
                'nullable',
                'integer',
                Rule::exists('pegawai', 'id')->where(fn ($q) => $q->where('tipe', TipePegawai::Guru->value)->where('status_aktif', true)->whereNull('deleted_at')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.unique' => 'Nama kelas sudah ada pada tahun ajaran tersebut.',
        ];
    }
}
