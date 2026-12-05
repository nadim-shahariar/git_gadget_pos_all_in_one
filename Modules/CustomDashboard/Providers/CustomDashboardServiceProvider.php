<?php

namespace Modules\CustomDashboard\Providers;

use Illuminate\Support\ServiceProvider;

class CustomDashboardServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'customdashboard');
    }
}
