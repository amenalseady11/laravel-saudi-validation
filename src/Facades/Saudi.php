<?php

namespace Ameen\SaudiValidation\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string clean(mixed $value)
 * @method static bool isNationalId(mixed $value, ?string $type = null)
 * @method static bool isCitizenId(mixed $value)
 * @method static bool isIqama(mixed $value)
 * @method static bool isMobile(mixed $value)
 * @method static string|null normalizeMobile(mixed $value, string $format = 'e164')
 * @method static bool isIban(mixed $value)
 * @method static array|null bankFromIban(mixed $value)
 * @method static string|null formatIban(mixed $value)
 * @method static bool isVatNumber(mixed $value)
 * @method static bool isCommercialRegistration(mixed $value)
 * @method static bool isPostalCode(mixed $value)
 * @method static bool isShortAddress(mixed $value)
 *
 * @see \Ameen\SaudiValidation\Saudi
 */
class Saudi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Ameen\SaudiValidation\Saudi::class;
    }
}
