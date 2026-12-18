<?php

namespace Outafrica\Momo\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static list<\Outafrica\Momo\PaymentOption> options(string $country, string $currency, \Outafrica\Momo\Journey|string $journey)
 * @method static list<string> countries(\Outafrica\Momo\Journey|string $journey)
 * @method static \Outafrica\Momo\Answer check(string $service, \Outafrica\Momo\Journey|string $journey, string $field, string $value)
 * @method static list<array{service: string, journey: string, date: string}> stale(?string $today = null)
 *
 * @see \Outafrica\Momo\Momo
 */
class Momo extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Outafrica\Momo\Momo::class;
    }
}
