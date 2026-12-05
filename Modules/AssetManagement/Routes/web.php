<?php

use Modules\AssetManagement\Http\Controllers\AssetController;

Route::get('/', [AssetController::class, 'index'])->name('asset.index');
Route::post('/', [AssetController::class, 'store'])->name('asset.store');
Route::post('/{id}/status', [AssetController::class, 'updateStatus'])->name('asset.status');
Route::delete('/{id}', [AssetController::class, 'destroy'])->name('asset.destroy');
