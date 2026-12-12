<?php

namespace App\Http\Requests\Guru;

use App\Enums\JenisNilai;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        $penugasan = $this->route('penugasan');

        return $penugasan && ($this->user()?->can('kelola', $penugasan) ?? false);
    }

    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::enum(JenisNilai::class)],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:50'],
            'judul' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'skor' => ['nullable', 'array'],
            'skor.*' => ['nullable', 'numeric', 'min:0', 'max:100', 'regex:/^\d{1,3}(\.\d{1,2})?$/'],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.before_or_equal' => 'Tanggal penilaian tidak boleh di masa depan.',
            'skor.*.min' => 'Skor minimal 0.',
            'skor.*.max' => 'Skor maksimal 100.',
            'skor.*.regex' => 'Skor maksimal 2 angka di belakang koma.',
        ];
    }
}
