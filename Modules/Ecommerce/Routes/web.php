<?php

use Modules\Ecommerce\Http\Controllers\OrderController;

Route::get('/', [OrderController::class, 'index'])->name('ecommerce.index');
Route::post('/links', [OrderController::class, 'storeLink'])->name('ecommerce.links.store');
Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('ecommerce.orders.status');
