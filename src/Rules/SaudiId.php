<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A Saudi citizen ID or resident iqama number. */
class SaudiId implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isNationalId($value)) {
            $fail('saudi-validation::validation.saudi_id')->translate();
        }
    }
}
