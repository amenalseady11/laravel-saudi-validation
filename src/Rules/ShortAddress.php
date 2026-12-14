<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A national address short code, like RRRD2929. */
class ShortAddress implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! app(Saudi::class)->isShortAddress($value)) {
            $fail('saudi-validation::validation.saudi_short_address')->translate();
        }
    }
}
