<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UrlHttps implements ValidationRule
{
    /**
     * Memastikan URL valid dan hanya memakai skema http atau https.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        $url = trim((string) $value);
        if (preg_match('#^https?://#i', $url) !== 1 || ! filter_var($url, FILTER_VALIDATE_URL)) {
            $fail('Kolom :attribute harus berupa URL http:// atau https:// yang valid.');
        }
    }
}
