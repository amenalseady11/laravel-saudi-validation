<?php

namespace Ameen\SaudiValidation;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class SaudiValidationServiceProvider extends ServiceProvider
{
    /** String rule name => method on the Saudi class. */
    public const RULES = [
        'saudi_id' => 'isNationalId',
        'saudi_citizen_id' => 'isCitizenId',
        'saudi_iqama' => 'isIqama',
        'saudi_mobile' => 'isMobile',
        'saudi_iban' => 'isIban',
        'saudi_vat' => 'isVatNumber',
        'saudi_cr' => 'isCommercialRegistration',
        'saudi_postal_code' => 'isPostalCode',
        'saudi_short_address' => 'isShortAddress',
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/saudi-validation.php', 'saudi-validation');

        $this->app->singleton(Saudi::class, fn ($app) => new Saudi($app['config']->get('saudi-validation.banks', [])));
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'saudi-validation');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/saudi-validation.php' => config_path('saudi-validation.php'),
            ], 'saudi-validation-config');

            $this->publishes([
                __DIR__.'/../lang' => $this->app->langPath('vendor/saudi-validation'),
            ], 'saudi-validation-lang');
        }

        if (! $this->app['config']->get('saudi-validation.register_string_rules', true)) {
            return;
        }

        foreach (self::RULES as $name => $method) {
            Validator::extend($name, function ($attribute, $value) use ($method) {
                return $this->app->make(Saudi::class)->{$method}($value);
            }, trans("saudi-validation::validation.{$name}"));

            Validator::replacer($name, function ($message, $attribute, $rule, $parameters, $validator) use ($name) {
                return $validator->getTranslator()->get("saudi-validation::validation.{$name}", [
                    'attribute' => $validator->getDisplayableAttribute($attribute),
                ]);
            });
        }
    }
}
