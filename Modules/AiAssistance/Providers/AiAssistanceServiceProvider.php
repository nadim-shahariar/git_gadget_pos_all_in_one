<?php

namespace Modules\AiAssistance\Providers;

use Illuminate\Support\ServiceProvider;

class AiAssistanceServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'aiassistance');
    }
}
