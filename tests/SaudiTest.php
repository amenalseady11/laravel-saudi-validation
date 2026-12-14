<?php

namespace Ameen\SaudiValidation\Tests;

use Ameen\SaudiValidation\Facades\Saudi;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class SaudiTest extends TestCase
{
    #[Test]
    public function it_accepts_citizen_and_resident_ids_with_a_correct_check_digit(): void
    {
        $citizen = self::idWithCheckDigit('104567891');
        $resident = self::idWithCheckDigit('234567891');

        $this->assertTrue(Saudi::isNationalId($citizen));
        $this->assertTrue(Saudi::isNationalId($resident));
        $this->assertTrue(Saudi::isCitizenId($citizen));
        $this->assertFalse(Saudi::isCitizenId($resident));
        $this->assertTrue(Saudi::isIqama($resident));
        $this->assertFalse(Saudi::isIqama($citizen));
    }

    #[Test]
    public function it_rejects_ids_with_a_wrong_check_digit_length_or_prefix(): void
    {
        $valid = self::idWithCheckDigit('104567891');
        $wrongCheck = substr($valid, 0, 9).(((int) $valid[9] + 1) % 10);

        $this->assertFalse(Saudi::isNationalId($wrongCheck));
        $this->assertFalse(Saudi::isNationalId('10456789'));
        $this->assertFalse(Saudi::isNationalId('3'.substr($valid, 1)));
        $this->assertFalse(Saudi::isNationalId(''));
        $this->assertFalse(Saudi::isNationalId(null));
    }

    #[Test]
    public function it_reads_arabic_indic_digits_and_spaces(): void
    {
        $valid = self::idWithCheckDigit('104567891');
        $arabic = strtr($valid, ['0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩']);

        $this->assertTrue(Saudi::isNationalId($arabic));
        $this->assertTrue(Saudi::isNationalId(substr($valid, 0, 5).' '.substr($valid, 5)));
    }

    public static function mobiles(): array
    {
        return [
            ['0501234567', '+966501234567'],
            ['501234567', '+966501234567'],
            ['+966501234567', '+966501234567'],
            ['00966501234567', '+966501234567'],
            ['966 55 123 4567', '+966551234567'],
            ['٠٥٥١٢٣٤٥٦٧', '+966551234567'],
            ['(055) 123-4567', '+966551234567'],
        ];
    }

    #[Test]
    #[DataProvider('mobiles')]
    public function it_normalizes_saudi_mobiles(string $input, string $expected): void
    {
        $this->assertTrue(Saudi::isMobile($input));
        $this->assertSame($expected, Saudi::normalizeMobile($input));
    }

    #[Test]
    public function it_formats_mobiles_and_rejects_landlines(): void
    {
        $this->assertSame('0501234567', Saudi::normalizeMobile('+966501234567', 'local'));
        $this->assertSame('+966 50 123 4567', Saudi::normalizeMobile('0501234567', 'international'));
        $this->assertNull(Saudi::normalizeMobile('0112345678'));
        $this->assertFalse(Saudi::isMobile('05012345'));
        $this->assertFalse(Saudi::isMobile('+971501234567'));
    }

    #[Test]
    public function it_checks_ibans_and_finds_the_bank(): void
    {
        $iban = 'SA0380000000608010167519';

        $this->assertTrue(Saudi::isIban($iban));
        $this->assertTrue(Saudi::isIban('sa03 8000 0000 6080 1016 7519'));
        $this->assertFalse(Saudi::isIban('SA0480000000608010167519'));
        $this->assertFalse(Saudi::isIban('AE070331234567890123456'));
        $this->assertSame('Al Rajhi Bank', Saudi::bankFromIban($iban)['en']);
        $this->assertSame('مصرف الراجحي', Saudi::bankFromIban($iban)['ar']);
        $this->assertSame('80', Saudi::bankFromIban($iban)['code']);
        $this->assertSame('SA03 8000 0000 6080 1016 7519', Saudi::formatIban($iban));
        $this->assertNull(Saudi::bankFromIban('SA0480000000608010167519'));
    }

    #[Test]
    public function it_checks_vat_cr_postal_code_and_short_address(): void
    {
        $this->assertTrue(Saudi::isVatNumber('300000000000003'));
        $this->assertTrue(Saudi::isVatNumber('310122393500003'));
        $this->assertFalse(Saudi::isVatNumber('200000000000003'));
        $this->assertFalse(Saudi::isVatNumber('30000000000003'));

        $this->assertTrue(Saudi::isCommercialRegistration('4030123456'));
        $this->assertTrue(Saudi::isCommercialRegistration('7001234567'));
        $this->assertFalse(Saudi::isCommercialRegistration('403012345'));

        $this->assertTrue(Saudi::isPostalCode('23511'));
        $this->assertTrue(Saudi::isPostalCode('23511-2345'));
        $this->assertFalse(Saudi::isPostalCode('2351'));

        $this->assertTrue(Saudi::isShortAddress('RRRD2929'));
        $this->assertTrue(Saudi::isShortAddress('rrrd 2929'));
        $this->assertFalse(Saudi::isShortAddress('RRR2929'));
    }
}
