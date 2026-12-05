<?php

namespace Modules\Connector\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Connector\Http\Middleware\ConnectorAuth;

class ConnectorServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'connector');

        $this->app['router']->aliasMiddleware('connector.auth', ConnectorAuth::class);
    }
}
