<?php

namespace Outafrica\Momo;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Factory;
use Illuminate\Validation\Validator;
use InvalidArgumentException;
use Outafrica\Momo\Console\ReportCommand;

class MomoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Momo::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'momo');
        $this->callAfterResolving('validator', fn (Factory $validator) => $this->rule($validator));

        if ($this->app->runningInConsole()) {
            $this->commands([ReportCommand::class]);
            $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/momo')], 'momo-lang');
        }
    }

    /**
     * The rule 'momo:<service>,<journey>,<field>', such as 'momo:ke.mpesa,pay_bill,business'. It
     * fails only when the check says the value isn't valid. An app's own message wins over ours.
     */
    private function rule(Factory $factory): void
    {
        $factory->extend('momo', function (string $attribute, mixed $value, array $parameters, Validator $validator): bool {
            if (count($parameters) !== 3) {
                throw new InvalidArgumentException('The momo rule needs a service, a journey and a field, such as momo:ke.mpesa,pay_bill,business');
            }
            [$service, $journey, $field] = array_map('strval', $parameters);
            $momo = $this->app->make(Momo::class);
            $kind = $momo->kind($service, $journey, $field);
            if (is_string($value) && $momo->check($service, $journey, $field, $value)->valid) {
                return true;
            }
            $validator->fallbackMessages["{$attribute}.momo"] = trans('momo::validation.'.$kind->value);

            return false;
        });
    }
}
