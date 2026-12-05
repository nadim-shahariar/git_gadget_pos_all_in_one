<?php

namespace Modules\Hms\Providers;

use Illuminate\Support\ServiceProvider;

class HmsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'hms');
    }
}
