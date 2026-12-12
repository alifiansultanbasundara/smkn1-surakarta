<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class KontakAtauLink implements ValidationRule
{
    /**
     * Menolak skema berbahaya seperti javascript: atau data: pada kontak/tautan BKK.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $nilai = trim((string) $value);
        if (preg_match('/^\s*(javascript|data|vbscript)\s*:/i', $nilai) === 1) {
            $fail('Kolom :attribute mengandung skema tautan yang tidak diizinkan.');

            return;
        }

        if (str_contains($nilai, '://') && preg_match('#^https?://#i', $nilai) !== 1) {
            $fail('Tautan pada :attribute hanya boleh menggunakan http:// atau https://.');
        }
    }
}
