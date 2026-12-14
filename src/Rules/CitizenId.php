<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A Saudi citizen national ID (starts with 1). */
class CitizenId implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isCitizenId($value)) {
            $fail('saudi-validation::validation.saudi_citizen_id')->translate();
        }
    }
}
