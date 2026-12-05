<?php

use Modules\Project\Http\Controllers\ProjectController;

Route::get('/', [ProjectController::class, 'index'])->name('project.index');
Route::post('/', [ProjectController::class, 'store'])->name('project.store');
Route::delete('/{id}', [ProjectController::class, 'destroy'])->name('project.destroy');
Route::post('/{id}/tasks', [ProjectController::class, 'storeTask'])->name('project.tasks.store');
Route::post('/tasks/{id}/toggle', [ProjectController::class, 'toggleTask'])->name('project.tasks.toggle');
