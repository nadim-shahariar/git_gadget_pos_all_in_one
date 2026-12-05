<?php

use Modules\Manufacturing\Http\Controllers\ManufacturingController;

Route::get('/', [ManufacturingController::class, 'index'])->name('manufacturing.index');
Route::post('/recipes', [ManufacturingController::class, 'storeRecipe'])->name('manufacturing.recipes.store');
Route::delete('/recipes/{id}', [ManufacturingController::class, 'destroyRecipe'])->name('manufacturing.recipes.destroy');
Route::post('/orders', [ManufacturingController::class, 'storeOrder'])->name('manufacturing.orders.store');
Route::post('/orders/{id}/advance', [ManufacturingController::class, 'advanceOrder'])->name('manufacturing.orders.advance');
