<?php

namespace App\Http\Requests\Admin;

use App\Rules\YoutubeUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdatePengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'hero_judul' => ['required', 'string', 'max:150'],
            'hero_subjudul' => ['required', 'string', 'max:250'],
            'sejarah' => ['required', 'string', 'max:5000'],
            'visi' => ['required', 'string', 'max:1000'],
            'misi' => ['required', 'string', 'max:3000'],
            'alamat' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'max:150'],
            'video_profil_youtube_id' => ['nullable', 'string', 'max:255', new YoutubeUrl],
            'bobot_tugas' => ['required', 'integer', 'min:0', 'max:100'],
            'bobot_ulangan_harian' => ['required', 'integer', 'min:0', 'max:100'],
            'bobot_uts' => ['required', 'integer', 'min:0', 'max:100'],
            'bobot_uas' => ['required', 'integer', 'min:0', 'max:100'],
            'kkm' => ['required', 'integer', 'min:1', 'max:100'],
            'maks_ekskul_per_siswa' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $totalBobot = (int) $this->input('bobot_tugas', 0)
                    + (int) $this->input('bobot_ulangan_harian', 0)
                    + (int) $this->input('bobot_uts', 0)
                    + (int) $this->input('bobot_uas', 0);

                if ($totalBobot !== 100) {
                    $validator->errors()->add('bobot_tugas', "Jumlah bobot nilai (Tugas + UH + UTS + UAS) harus tepat 100 (saat ini: {$totalBobot}).");
                }
            },
        ];
    }
}
