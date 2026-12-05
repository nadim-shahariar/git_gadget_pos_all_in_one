<?php

namespace Modules\Repair\Providers;

use Illuminate\Support\ServiceProvider;

class RepairServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'repair');
    }

    public function register()
    {
    }
}
