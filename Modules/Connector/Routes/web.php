<?php

use Modules\Connector\Http\Controllers\TokenController;

Route::get('/', [TokenController::class, 'index'])->name('connector.index');
Route::post('/tokens', [TokenController::class, 'store'])->name('connector.tokens.store');
Route::delete('/tokens/{id}', [TokenController::class, 'destroy'])->name('connector.tokens.destroy');
