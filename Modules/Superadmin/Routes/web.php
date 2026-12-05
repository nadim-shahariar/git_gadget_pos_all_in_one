<?php

use Modules\Superadmin\Http\Controllers\SaasController;

Route::get('/', [SaasController::class, 'index'])->name('saas.index');
Route::post('/packages', [SaasController::class, 'storePackage'])->name('saas.packages.store');
Route::delete('/packages/{id}', [SaasController::class, 'destroyPackage'])->name('saas.packages.destroy');
Route::post('/subscriptions', [SaasController::class, 'subscribe'])->name('saas.subscriptions.store');
Route::post('/subscriptions/{id}/cancel', [SaasController::class, 'cancel'])->name('saas.subscriptions.cancel');
