<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A Saudi postal code. */
class PostalCode implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isPostalCode($value)) {
            $fail('saudi-validation::validation.saudi_postal_code')->translate();
        }
    }
}
