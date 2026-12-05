<?php

namespace Modules\Cms\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Cms\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])->prefix('cms')->namespace($this->namespace)->group(__DIR__.'/../Routes/web.php');
        Route::middleware(['web'])->prefix('p')->namespace($this->namespace)->group(__DIR__.'/../Routes/public.php');
    }
}
