<?php

namespace App\Http\Requests\Guru;

use App\Enums\StatusPresensi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePresensiRequest extends FormRequest
{
    public function authorize(): bool
    {
        $penugasan = $this->route('penugasan');

        return $penugasan && ($this->user()?->can('kelola', $penugasan) ?? false);
    }

    public function rules(): array
    {
        $maxKb = (int) config('sekolah.upload.bukti_presensi_kb', 2048);

        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'pertemuan_ke' => ['required', 'integer', 'min:1', 'max:100'],
            'topik' => ['nullable', 'string', 'max:200'],
            'status' => ['required', 'array', 'min:1'],
            'status.*' => ['required', Rule::enum(StatusPresensi::class)],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string', 'max:255'],
            'bukti' => ['nullable', 'array'],
            'bukti.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', "max:{$maxKb}"],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.before_or_equal' => 'Tanggal presensi tidak boleh di masa depan.',
            'bukti.*.mimes' => 'Bukti izin/sakit harus berformat pdf, jpg, jpeg, atau png.',
            'bukti.*.max' => 'Ukuran bukti izin/sakit maksimal 2 MB.',
        ];
    }
}
