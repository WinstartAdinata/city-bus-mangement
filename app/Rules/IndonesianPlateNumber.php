<?php

namespace App\Rules;

use App\Services\Utilities\PlateNumber;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IndonesianPlateNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !PlateNumber::isValid($value)) {
            $fail(__('messages.validation.plate_number'));
        }
    }
}
