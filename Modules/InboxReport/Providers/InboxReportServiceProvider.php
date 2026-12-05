<?php

namespace Modules\InboxReport\Providers;

use Illuminate\Support\ServiceProvider;

class InboxReportServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'inboxreport');
    }
}
