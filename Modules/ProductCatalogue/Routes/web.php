<?php

use Modules\ProductCatalogue\Http\Controllers\CatalogueController;

Route::get('/', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::post('/links', [CatalogueController::class, 'store'])->name('catalogue.links.store');
Route::delete('/links/{id}', [CatalogueController::class, 'destroy'])->name('catalogue.links.destroy');
