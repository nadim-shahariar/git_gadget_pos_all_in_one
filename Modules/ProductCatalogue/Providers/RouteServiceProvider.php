<?php

namespace Modules\ProductCatalogue\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\ProductCatalogue\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])
            ->prefix('catalogue')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/web.php');

        Route::middleware(['web'])
            ->prefix('c')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/public.php');
    }
}
