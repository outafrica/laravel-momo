<?php

namespace Outafrica\Momo\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Outafrica\Momo\MomoServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [MomoServiceProvider::class];
    }
}
