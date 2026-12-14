<?php

namespace Ameen\SaudiValidation\Tests;

use Ameen\SaudiValidation\SaudiValidationServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [SaudiValidationServiceProvider::class];
    }

    /** Build a valid 10-digit ID from a 9-digit prefix by adding the check digit. */
    protected static function idWithCheckDigit(string $prefix): string
    {
        for ($check = 0; $check <= 9; $check++) {
            $id = $prefix.$check;
            $sum = 0;
            foreach (str_split($id) as $i => $digit) {
                $d = (int) $digit * ($i % 2 === 0 ? 2 : 1);
                $sum += $d > 9 ? $d - 9 : $d;
            }
            if ($sum % 10 === 0) {
                return $id;
            }
        }

        throw new \LogicException('unreachable');
    }
}
