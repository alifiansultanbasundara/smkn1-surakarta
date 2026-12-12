<?php

namespace App\Http\Requests\Guru;

use App\Enums\TipePengumpulan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $penugasan = $this->route('penugasan');

        return $penugasan && ($this->user()?->can('kelola', $penugasan) ?? false);
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.tugas_kb', 10240);

        return [
            'judul' => ['required', 'string', 'max:200'],
            'instruksi' => ['required', 'string', 'max:5000'],
            'tipe_pengumpulan' => ['required', Rule::enum(TipePengumpulan::class)],
            'batas_waktu' => ['required', 'date'],
            'lampiran' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png,txt',
                "max:{$maxKb}",
            ],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'lampiran.mimes' => 'Format lampiran harus pdf, doc, docx, ppt, pptx, xls, xlsx, zip, jpg, png, atau txt.',
            'lampiran.max' => 'Ukuran lampiran maksimal 10 MB.',
        ];
    }
}
