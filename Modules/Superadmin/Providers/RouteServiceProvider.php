<?php

namespace Modules\Superadmin\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Superadmin\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])
            ->prefix('saas')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/web.php');
    }
}
