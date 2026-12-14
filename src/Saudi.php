<?php

namespace Ameen\SaudiValidation;

/**
 * Checks and helpers for Saudi data formats.
 *
 * Every method accepts Arabic-Indic digits (٠١٢٣٤٥٦٧٨٩), Persian digits
 * and stray spaces or dashes, because that is what real users type.
 */
class Saudi
{
    /**
     * @param  array<string, array{en: string, ar: string}>  $banks
     */
    public function __construct(protected array $banks = [])
    {
        if ($this->banks === []) {
            $this->banks = require __DIR__.'/../config/saudi-validation.php';
            $this->banks = $this->banks['banks'];
        }
    }

    /** Convert Arabic-Indic and Persian digits to 0-9 and drop spaces, dashes and dots. */
    public static function clean(mixed $value): string
    {
        $value = strtr((string) $value, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]);

        return preg_replace('/[\s\-\.\x{200F}\x{200E}]+/u', '', $value) ?? '';
    }

    /** Saudi citizen ID (10 digits, starts with 1) or resident iqama (starts with 2). */
    public function isNationalId(mixed $value, ?string $type = null): bool
    {
        $id = static::clean($value);

        if (! preg_match('/^[12]\d{9}$/', $id)) {
            return false;
        }

        if ($type === 'citizen' && $id[0] !== '1') {
            return false;
        }

        if ($type === 'resident' && $id[0] !== '2') {
            return false;
        }

        return static::luhn($id);
    }

    public function isCitizenId(mixed $value): bool
    {
        return $this->isNationalId($value, 'citizen');
    }

    public function isIqama(mixed $value): bool
    {
        return $this->isNationalId($value, 'resident');
    }

    /** Saudi mobile in any common form: 05XXXXXXXX, 5XXXXXXXX, +9665XXXXXXXX, 009665XXXXXXXX. */
    public function isMobile(mixed $value): bool
    {
        return $this->normalizeMobile($value) !== null;
    }

    /**
     * Return the mobile number in the requested format, or null when it isn't a Saudi mobile.
     *
     * @param  'e164'|'local'|'international'  $format
     */
    public function normalizeMobile(mixed $value, string $format = 'e164'): ?string
    {
        $number = static::clean($value);
        $number = preg_replace('/[()]/', '', $number) ?? '';

        if (! preg_match('/^(?:\+966|00966|966|0)?(5\d{8})$/', $number, $m)) {
            return null;
        }

        return match ($format) {
            'local' => '0'.$m[1],
            'international' => '+966 '.substr($m[1], 0, 2).' '.substr($m[1], 2, 3).' '.substr($m[1], 5),
            default => '+966'.$m[1],
        };
    }

    /** Saudi IBAN: SA + 2 check digits + 2-digit bank code + 18 characters, checked with ISO 7064 mod 97. */
    public function isIban(mixed $value): bool
    {
        $iban = strtoupper(static::clean($value));

        if (! preg_match('/^SA\d{2}\d{2}[0-9A-Z]{18}$/', $iban)) {
            return false;
        }

        $rearranged = substr($iban, 4).substr($iban, 0, 4);
        $numeric = '';
        foreach (str_split($rearranged) as $char) {
            $numeric .= ctype_alpha($char) ? (string) (ord($char) - 55) : $char;
        }

        $remainder = 0;
        foreach (str_split($numeric, 7) as $chunk) {
            $remainder = (int) (($remainder.$chunk) % 97);
        }

        return $remainder === 1;
    }

    /**
     * The bank that issued a Saudi IBAN, or null when the IBAN is invalid or the code is unknown.
     *
     * @return array{code: string, en: string, ar: string}|null
     */
    public function bankFromIban(mixed $value): ?array
    {
        if (! $this->isIban($value)) {
            return null;
        }

        $code = substr(strtoupper(static::clean($value)), 4, 2);

        return isset($this->banks[$code]) ? ['code' => $code] + $this->banks[$code] : null;
    }

    /** Format an IBAN in groups of four: SA03 8000 0000 6080 1016 7519. */
    public function formatIban(mixed $value): ?string
    {
        if (! $this->isIban($value)) {
            return null;
        }

        return trim(chunk_split(strtoupper(static::clean($value)), 4, ' '));
    }

    /** ZATCA VAT registration number: 15 digits that start and end with 3. */
    public function isVatNumber(mixed $value): bool
    {
        return (bool) preg_match('/^3\d{13}3$/', static::clean($value));
    }

    /** Commercial registration (CR) number: 10 digits. Unified 700 numbers are 10 digits too. */
    public function isCommercialRegistration(mixed $value): bool
    {
        return (bool) preg_match('/^[1-7]\d{9}$/', static::clean($value));
    }

    /** Saudi postal code: 5 digits, optionally followed by a 4-digit additional number (12345-6789). */
    public function isPostalCode(mixed $value): bool
    {
        $raw = trim(strtr((string) $value, ['٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']));

        return (bool) preg_match('/^\d{5}(?:[\s\-]?\d{4})?$/', $raw);
    }

    /** National address short code: 4 letters and 4 digits, like RRRD2929. */
    public function isShortAddress(mixed $value): bool
    {
        return (bool) preg_match('/^[A-Z]{4}\d{4}$/', strtoupper(static::clean($value)));
    }

    protected static function luhn(string $digits): bool
    {
        $sum = 0;
        foreach (str_split($digits) as $i => $digit) {
            $d = (int) $digit;
            if ($i % 2 === 0) {
                $d *= 2;
                $d = $d > 9 ? $d - 9 : $d;
            }
            $sum += $d;
        }

        return $sum % 10 === 0;
    }
}
