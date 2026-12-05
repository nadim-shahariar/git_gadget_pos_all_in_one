<?php

use Modules\Cms\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index'])->name('cms.index');
Route::post('/', [PageController::class, 'store'])->name('cms.pages.store');
Route::delete('/{id}', [PageController::class, 'destroy'])->name('cms.pages.destroy');
