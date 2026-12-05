<?php

use Modules\InboxReport\Http\Controllers\InboxController;

Route::get('/', [InboxController::class, 'index'])->name('inbox.index');
Route::post('/', [InboxController::class, 'store'])->name('inbox.store');
Route::post('/{id}/read', [InboxController::class, 'markRead'])->name('inbox.read');
Route::delete('/{id}', [InboxController::class, 'destroy'])->name('inbox.destroy');
