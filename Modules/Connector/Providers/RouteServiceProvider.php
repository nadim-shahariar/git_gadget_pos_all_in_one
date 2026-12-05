<?php

namespace Modules\Connector\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Connector\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])
            ->prefix('connector')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/web.php');

        Route::middleware(['api', 'connector.auth'])
            ->prefix('api/connector')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/api.php');
    }
}
