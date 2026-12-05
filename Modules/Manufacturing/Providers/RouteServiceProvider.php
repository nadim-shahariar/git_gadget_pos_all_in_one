<?php

namespace Modules\Manufacturing\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\\Manufacturing\\Http\\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])
            ->prefix('manufacturing')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/web.php');
    }
}
