<?php

namespace Custom\UserDiscounts\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Custom\UserDiscounts\UserDiscountsServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            UserDiscountsServiceProvider::class,
        ];
    }
}
