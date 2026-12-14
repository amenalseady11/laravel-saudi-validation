<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A resident iqama number (starts with 2). */
class Iqama implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isIqama($value)) {
            $fail('saudi-validation::validation.saudi_iqama')->translate();
        }
    }
}
