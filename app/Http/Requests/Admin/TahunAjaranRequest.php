<?php

namespace App\Http\Requests\Admin;

use App\Enums\Semester;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TahunAjaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $taId = $this->route('tahun_ajaran')?->id;

        return [
            'nama' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('tahun_ajaran', 'nama')
                    ->where(fn ($q) => $q->where('semester', $this->input('semester')))
                    ->ignore($taId),
            ],
            'semester' => ['required', Rule::enum(Semester::class)],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.regex' => 'Format tahun ajaran harus YYYY/YYYY, contoh: 2026/2027.',
            'nama.unique' => 'Tahun ajaran dan semester tersebut sudah terdaftar.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}
