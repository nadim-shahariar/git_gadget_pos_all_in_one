<?php

namespace Modules\Hms\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Hms\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])->prefix('hms')->namespace($this->namespace)->group(__DIR__.'/../Routes/web.php');
    }
}
