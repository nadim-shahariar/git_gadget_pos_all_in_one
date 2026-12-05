<?php

use Modules\ProductCatalogue\Http\Controllers\CatalogueController;

Route::get('/{token}', [CatalogueController::class, 'show'])->name('catalogue.public');
