<?php

namespace Ameen\SaudiValidation\Rules;

use Ameen\SaudiValidation\Saudi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A Saudi IBAN with a valid check sum, optionally limited to certain banks. */
class SaudiIban implements ValidationRule
{
    /** @var list<string> */
    protected array $banks = [];

    /** Only accept IBANs from these bank codes, like SaudiIban::banks('80', '05'). */
    public static function banks(string ...$codes): static
    {
        $rule = new static;
        $rule->banks = $codes;

        return $rule;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $saudi = app(Saudi::class);

        if (! $saudi->isIban($value)) {
            $fail('saudi-validation::validation.saudi_iban')->translate();

            return;
        }

        if ($this->banks !== []) {
            $code = substr(strtoupper(Saudi::clean($value)), 4, 2);

            if (! in_array($code, $this->banks, true)) {
                $fail('saudi-validation::validation.saudi_iban_bank')->translate();
            }
        }
    }
}
