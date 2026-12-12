<?php

namespace App\Http\Requests\Admin;

use App\Enums\KelompokMapel;
use App\Enums\TipePegawai;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePenugasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $penugasanId = $this->route('penugasan_mengajar')?->id;

        return [
            'pegawai_id' => [
                'required',
                'integer',
                Rule::exists('pegawai', 'id')->where(fn ($q) => $q->where('tipe', TipePegawai::Guru->value)->where('status_aktif', true)->whereNull('deleted_at')),
            ],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'mata_pelajaran_id' => [
                'required',
                'integer',
                'exists:mata_pelajaran,id',
                Rule::unique('penugasan_mengajar', 'mata_pelajaran_id')
                    ->where(fn ($q) => $q->where('kelas_id', $this->input('kelas_id')))
                    ->ignore($penugasanId),
            ],
            'jam_per_minggu' => ['nullable', 'integer', 'min:1', 'max:24'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $kelasId = $this->input('kelas_id');
                $mapelId = $this->input('mata_pelajaran_id');
                if (! $kelasId || ! $mapelId) {
                    return;
                }

                $kelas = Kelas::query()->find($kelasId);
                $mapel = MataPelajaran::query()->find($mapelId);
                if (! $kelas || ! $mapel) {
                    return;
                }

                if ($mapel->kelompok === KelompokMapel::Kejuruan && $mapel->jurusan_id !== $kelas->jurusan_id) {
                    $validator->errors()->add('mata_pelajaran_id', 'Mata pelajaran kejuruan harus sesuai dengan jurusan kelas yang dipilih.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'mata_pelajaran_id.unique' => 'Mata pelajaran tersebut sudah memiliki guru pengampu di kelas ini.',
        ];
    }
}
