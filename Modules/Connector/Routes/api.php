<?php

use Modules\Connector\Http\Controllers\ApiController;

Route::get('/products', [ApiController::class, 'products']);
Route::get('/customers', [ApiController::class, 'customers']);
Route::get('/sales', [ApiController::class, 'sales']);
