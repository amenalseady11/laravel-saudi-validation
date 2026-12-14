<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A commercial registration (CR) number. */
class CommercialRegistration implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isCommercialRegistration($value)) {
            $fail('saudi-validation::validation.saudi_cr')->translate();
        }
    }
}
