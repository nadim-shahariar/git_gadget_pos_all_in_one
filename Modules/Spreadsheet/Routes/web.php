<?php

use Modules\Spreadsheet\Http\Controllers\SheetController;

Route::get('/', [SheetController::class, 'index'])->name('sheets.index');
Route::post('/', [SheetController::class, 'store'])->name('sheets.store');
Route::get('/{id}', [SheetController::class, 'edit'])->name('sheets.edit');
Route::post('/{id}', [SheetController::class, 'save'])->name('sheets.save');
Route::delete('/{id}', [SheetController::class, 'destroy'])->name('sheets.destroy');
