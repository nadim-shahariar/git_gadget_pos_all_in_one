<?php

use Modules\Repair\Http\Controllers\RepairController;

Route::get('/', [RepairController::class, 'index'])->name('repair.index');
Route::post('/jobs', [RepairController::class, 'store'])->name('repair.jobs.store');
Route::post('/jobs/{id}/status', [RepairController::class, 'updateStatus'])->name('repair.jobs.status');
Route::delete('/jobs/{id}', [RepairController::class, 'destroy'])->name('repair.jobs.destroy');
