<?php

namespace App\Http\Requests\Siswa;

use App\Enums\TipePengumpulan;
use App\Rules\UrlHttps;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class KumpulTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $tugas = $this->route('tugas');

        return $tugas && ($this->user()?->can('kumpulkan', $tugas) ?? false);
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.tugas_kb', 10240);

        return [
            'file_tugas' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png,txt',
                "max:{$maxKb}",
            ],
            'link' => ['nullable', 'string', 'max:500', new UrlHttps],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $tugas = $this->route('tugas');
                $siswa = $this->user()?->siswa;
                if (! $tugas || ! $siswa) {
                    return;
                }

                $pengumpulanLama = $tugas->pengumpulan()->where('siswa_id', $siswa->id)->first();
                $punyaFile = $this->hasFile('file_tugas') || ($pengumpulanLama && $pengumpulanLama->file_path);
                $punyaLink = ! empty($this->input('link'));

                if ($tugas->tipe_pengumpulan === TipePengumpulan::File && ! $punyaFile) {
                    $validator->errors()->add('file_tugas', 'Tugas ini mewajibkan unggahan berkas.');
                } elseif ($tugas->tipe_pengumpulan === TipePengumpulan::Link && ! $punyaLink) {
                    $validator->errors()->add('link', 'Tugas ini mewajibkan tautan URL (http/https).');
                } elseif ($tugas->tipe_pengumpulan === TipePengumpulan::Keduanya && ! $punyaFile && ! $punyaLink) {
                    $validator->errors()->add('file_tugas', 'Unggah berkas atau tempelkan tautan URL hasil tugas Anda.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'file_tugas.mimes' => 'Format file harus pdf, doc, docx, ppt, pptx, xls, xlsx, zip, jpg, png, atau txt.',
            'file_tugas.max' => 'Ukuran file pengumpulan maksimal 10 MB.',
        ];
    }
}
