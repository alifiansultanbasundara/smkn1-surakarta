<?php

namespace App\Http\Requests\Admin;

use App\Enums\KelompokMapel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MataPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $mapelId = $this->route('mata_pelajaran')?->id;
        $isKejuruan = $this->input('kelompok') === KelompokMapel::Kejuruan->value;

        return [
            'kode' => ['required', 'string', 'max:15', Rule::unique('mata_pelajaran', 'kode')->ignore($mapelId)],
            'nama' => ['required', 'string', 'max:150'],
            'kelompok' => ['required', Rule::enum(KelompokMapel::class)],
            'jurusan_id' => [$isKejuruan ? 'required' : 'nullable', 'integer', 'exists:jurusan,id'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'jurusan_id.required' => 'Jurusan wajib dipilih untuk mata pelajaran kelompok kejuruan.',
        ];
    }
}
