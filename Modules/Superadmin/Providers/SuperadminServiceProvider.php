<?php

namespace Modules\Superadmin\Providers;

use Illuminate\Support\ServiceProvider;

class SuperadminServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'superadmin');
    }
}
