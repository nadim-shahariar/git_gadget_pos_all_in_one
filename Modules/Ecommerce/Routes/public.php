<?php

use Modules\Ecommerce\Http\Controllers\OrderController;

Route::get('/{token}', [OrderController::class, 'shop'])->name('ecommerce.shop');
Route::post('/{token}/order', [OrderController::class, 'placeOrder'])->name('ecommerce.order');
