<?php

namespace Modules\Spreadsheet\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = 'Modules\Spreadsheet\Http\Controllers';

    public function map()
    {
        Route::middleware(['web', 'auth', 'setData'])->prefix('sheets')->namespace($this->namespace)->group(__DIR__.'/../Routes/web.php');
    }
}
