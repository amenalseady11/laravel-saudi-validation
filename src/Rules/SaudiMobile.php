<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A Saudi mobile number in any common format. */
class SaudiMobile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isMobile($value)) {
            $fail('saudi-validation::validation.saudi_mobile')->translate();
        }
    }
}
