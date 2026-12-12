<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class NilaiPengumpulanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $penugasan = $this->route('penugasan');

        return $penugasan && ($this->user()?->can('kelola', $penugasan) ?? false);
    }

    public function rules(): array
    {
        return [
            'skor' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'umpan_balik' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
