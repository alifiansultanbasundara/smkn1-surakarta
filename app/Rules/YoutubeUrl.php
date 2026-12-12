<?php

namespace App\Rules;

use App\Support\Helpers;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class YoutubeUrl implements ValidationRule
{
    /**
     * Memastikan input berupa URL YouTube atau ID video 11 karakter yang valid.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (Helpers::ekstrakYoutubeId((string) $value) === null) {
            $fail('Kolom :attribute harus berupa tautan YouTube atau ID video YouTube yang valid.');
        }
    }
}
