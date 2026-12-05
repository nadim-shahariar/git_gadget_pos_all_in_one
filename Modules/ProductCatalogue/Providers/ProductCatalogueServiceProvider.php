<?php

namespace Modules\ProductCatalogue\Providers;

use Illuminate\Support\ServiceProvider;

class ProductCatalogueServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'productcatalogue');
    }
}
