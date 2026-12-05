<?php

namespace Modules\AssetManagement\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\\AssetManagement\\Http\\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])
            ->prefix('assets')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/web.php');
    }
}
