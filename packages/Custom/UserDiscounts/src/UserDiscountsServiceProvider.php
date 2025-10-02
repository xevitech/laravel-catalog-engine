<?php

namespace Custom\UserDiscounts;

use Illuminate\Support\ServiceProvider;

class UserDiscountsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Load migrations from package
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Publish config file
        $this->publishes([
            __DIR__.'/Config/user_discounts.php' => config_path('user_discounts.php')
        ], 'config');
    }

    public function register()
    {
        // Merge default config
        $this->mergeConfigFrom(__DIR__.'/Config/user_discounts.php', 'user_discounts');

        // Bind DiscountManager service
        $this->app->singleton('discounts', function () {
            return new Services\DiscountManager();
        });
    }
}
