<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidEmployeeCode implements ValidationRule
{
    /**
     * Valid format: EMP- followed by exactly 4 digits (example: EMP-0001).
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^EMP-[0-9]{4}$/', $value)) {
            $fail('The :attribute must use the format EMP-0001 (EMP- followed by 4 digits).');
        }
    }
}
