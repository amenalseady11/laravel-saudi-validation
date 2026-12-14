<?php

namespace Ameen\SaudiValidation\Tests;

use Ameen\SaudiValidation\Rules\SaudiIban;
use Ameen\SaudiValidation\Rules\SaudiId;
use Ameen\SaudiValidation\Rules\SaudiMobile;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\Test;

class ValidationRulesTest extends TestCase
{
    #[Test]
    public function string_rules_pass_and_fail(): void
    {
        $data = [
            'id' => self::idWithCheckDigit('112233445'),
            'mobile' => '0551234567',
            'iban' => 'SA0380000000608010167519',
            'vat' => '300000000000003',
        ];

        $rules = ['id' => 'saudi_id', 'mobile' => 'saudi_mobile', 'iban' => 'saudi_iban', 'vat' => 'saudi_vat'];

        $this->assertTrue(Validator::make($data, $rules)->passes());
        $this->assertTrue(Validator::make(['id' => '123'], ['id' => 'saudi_id'])->fails());
    }

    #[Test]
    public function rule_objects_give_english_and_arabic_messages(): void
    {
        $validator = Validator::make(['mobile' => '12345'], ['mobile' => [new SaudiMobile]]);
        $this->assertSame('The mobile must be a valid Saudi mobile number.', $validator->errors()->first('mobile'));

        app()->setLocale('ar');
        $validator = Validator::make(['id' => '12345'], ['id' => [new SaudiId]], [], ['id' => 'رقم الهوية']);
        $this->assertSame('حقل رقم الهوية يجب أن يكون رقم هوية وطنية أو إقامة صحيحاً.', $validator->errors()->first('id'));
    }

    #[Test]
    public function string_rules_use_the_package_message(): void
    {
        $validator = Validator::make(['vat' => '1'], ['vat' => 'saudi_vat']);

        $this->assertSame('The vat must be a valid VAT registration number.', $validator->errors()->first('vat'));
    }

    #[Test]
    public function iban_rule_can_be_limited_to_banks(): void
    {
        $alRajhi = 'SA0380000000608010167519';

        $this->assertTrue(Validator::make(['iban' => $alRajhi], ['iban' => [SaudiIban::banks('80', '05')]])->passes());

        $validator = Validator::make(['iban' => $alRajhi], ['iban' => [SaudiIban::banks('10')]]);
        $this->assertTrue($validator->fails());
        $this->assertSame('The iban must be an IBAN from one of the accepted banks.', $validator->errors()->first('iban'));
    }

    #[Test]
    public function string_rules_are_registered(): void
    {
        $this->assertArrayHasKey('saudi_id', Validator::make([], [])->extensions);
    }
}
