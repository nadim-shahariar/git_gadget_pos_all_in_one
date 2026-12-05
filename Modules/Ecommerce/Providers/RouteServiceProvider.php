<?php

namespace Modules\Ecommerce\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Ecommerce\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])->prefix('ecommerce')->namespace($this->namespace)->group(__DIR__.'/../Routes/web.php');
        Route::middleware(['web'])->prefix('shop')->namespace($this->namespace)->group(__DIR__.'/../Routes/public.php');
    }
}
