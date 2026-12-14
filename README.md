# Laravel Saudi Validation

[![tests](https://github.com/amenalseady11/laravel-saudi-validation/actions/workflows/tests.yml/badge.svg)](https://github.com/amenalseady11/laravel-saudi-validation/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
![Laravel](https://img.shields.io/badge/Laravel-11%20%7C%2012%20%7C%2013-ff2d20)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Validation rules for Saudi data in Laravel: **national ID, iqama, mobile numbers, IBAN (with the bank's name), VAT number, CR number, postal code and national address short code**. Messages in Arabic and English.

[العربية ↓](#بالعربي)

## Why

Phone validation is one of the most installed needs in Laravel (`propaganistas/laravel-phone` has over 50 million downloads), but Saudi-specific checks are scattered across old snippets. A national ID that only checks "10 digits" lets typos through; the real check digit catches them. Users also type `٠٥٥…`, `+966 55…` or `055-…`, and a good rule should accept all of them.

This package gives you one place for all of it:

- Real check digits: Luhn for national ID and iqama, ISO 7064 mod 97 for IBAN.
- Reads Arabic-Indic digits (٠١٢٣…), spaces and dashes.
- Tells you which bank an IBAN belongs to, in Arabic and English.
- Normalizes mobile numbers to `+9665XXXXXXXX` before you save them.
- Works as string rules (`'saudi_id'`) or rule objects (`new SaudiId`).

## Install

```bash
composer require amenalseady11/laravel-saudi-validation
```

The service provider and the `Saudi` facade register themselves. To change the bank list or turn off the string rules:

```bash
php artisan vendor:publish --tag=saudi-validation-config
php artisan vendor:publish --tag=saudi-validation-lang   # to edit the messages
```

## Usage

### In a form request

```php
public function rules(): array
{
    return [
        'national_id' => ['required', 'saudi_id'],       // citizen ID or iqama
        'mobile'      => ['required', 'saudi_mobile'],
        'iban'        => ['nullable', 'saudi_iban'],
        'vat_number'  => ['nullable', 'saudi_vat'],
        'cr_number'   => ['nullable', 'saudi_cr'],
        'postal_code' => ['nullable', 'saudi_postal_code'],
        'short_address' => ['nullable', 'saudi_short_address'],
    ];
}
```

| Rule | Accepts |
| --- | --- |
| `saudi_id` | Citizen ID (starts with 1) or iqama (starts with 2), with a valid check digit |
| `saudi_citizen_id` | Citizen ID only |
| `saudi_iqama` | Iqama only |
| `saudi_mobile` | `05XXXXXXXX`, `5XXXXXXXX`, `+9665XXXXXXXX`, `009665XXXXXXXX`, with spaces, dashes or Arabic digits |
| `saudi_iban` | `SA` + 22 characters with a valid mod 97 check |
| `saudi_vat` | 15 digits that start and end with 3 (ZATCA format) |
| `saudi_cr` | 10-digit commercial registration number |
| `saudi_postal_code` | `12345` or `12345-6789` |
| `saudi_short_address` | National address short code, like `RRRD2929` |

### Rule objects

```php
use Ameen\SaudiValidation\Rules\SaudiId;
use Ameen\SaudiValidation\Rules\SaudiMobile;
use Ameen\SaudiValidation\Rules\SaudiIban;

$request->validate([
    'national_id' => ['required', new SaudiId],
    'mobile'      => ['required', new SaudiMobile],
    // Only accept IBANs from Al Rajhi (80) or Alinma (05)
    'iban'        => ['required', SaudiIban::banks('80', '05')],
]);
```

### Helpers

```php
use Ameen\SaudiValidation\Facades\Saudi;

Saudi::normalizeMobile('٠٥٥ ١٢٣ ٤٥٦٧');              // "+966551234567"
Saudi::normalizeMobile('+966551234567', 'local');     // "0551234567"
Saudi::normalizeMobile('0551234567', 'international'); // "+966 55 123 4567"

Saudi::bankFromIban('SA0380000000608010167519');
// ['code' => '80', 'en' => 'Al Rajhi Bank', 'ar' => 'مصرف الراجحي']

Saudi::formatIban('sa0380000000608010167519');        // "SA03 8000 0000 6080 1016 7519"

Saudi::isIqama('2…');                                 // true / false
```

A handy pattern: validate with `saudi_mobile`, then save `Saudi::normalizeMobile($request->mobile)` so every number in your database has the same shape.

## What it doesn't do

These rules check the **format and check digits**. They don't ask any government service whether an ID or a CR number exists or is active. For that you need an official integration (for example Absher, Nafath or Wathq).

## Testing

```bash
composer test
```

---

## بالعربي

حزمة Laravel للتحقق من البيانات السعودية: **رقم الهوية الوطنية، الإقامة، رقم الجوال، الآيبان (مع اسم البنك)، الرقم الضريبي، السجل التجاري، الرمز البريدي والعنوان الوطني المختصر**، مع رسائل خطأ بالعربي والإنجليزي.

### ليش هذي الحزمة؟

التحقق من "10 أرقام" فقط يمرر أرقام هوية فيها خطأ مطبعي. هذي الحزمة تتحقق من **رقم التحقق الحقيقي** (خوارزمية Luhn للهوية والإقامة، وmod 97 للآيبان)، وتقبل الأرقام العربية (٠١٢٣) والمسافات والشرطات اللي يكتبها المستخدم فعلاً، وتعرف اسم البنك من الآيبان، وتوحّد رقم الجوال بصيغة `+9665XXXXXXXX` قبل الحفظ.

### التثبيت

```bash
composer require amenalseady11/laravel-saudi-validation
```

### الاستخدام

```php
$request->validate([
    'national_id' => ['required', 'saudi_id'],
    'mobile'      => ['required', 'saudi_mobile'],
    'iban'        => ['nullable', 'saudi_iban'],
    'vat_number'  => ['nullable', 'saudi_vat'],
]);

use Ameen\SaudiValidation\Facades\Saudi;

Saudi::normalizeMobile('٠٥٥ ١٢٣ ٤٥٦٧');            // "+966551234567"
Saudi::bankFromIban('SA0380000000608010167519')['ar']; // "مصرف الراجحي"
```

رسائل الخطأ تظهر بالعربي تلقائياً إذا كانت لغة التطبيق `ar`.

> ملاحظة: الحزمة تتحقق من **صيغة** الرقم ورقم التحقق، ولا تتصل بأي جهة حكومية للتأكد من وجود الرقم.

## License

MIT. See [LICENSE](LICENSE).
