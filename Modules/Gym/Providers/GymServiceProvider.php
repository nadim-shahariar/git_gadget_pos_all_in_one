<?php

namespace Modules\Gym\Providers;

use Illuminate\Support\ServiceProvider;

class GymServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'gym');
    }

    public function register()
    {
    }
}
