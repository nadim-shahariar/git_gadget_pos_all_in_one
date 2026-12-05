<?php

namespace Modules\Project\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Project\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])
            ->prefix('projects')
            ->namespace($this->namespace)
            ->group(__DIR__.'/../Routes/web.php');
    }
}
