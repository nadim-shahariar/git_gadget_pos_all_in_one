<?php

use Modules\Essentials\Http\Controllers\HrController;
use Modules\Essentials\Http\Controllers\ToDoController;

Route::get('/', [HrController::class, 'index'])->name('hr.index');
Route::post('/employees', [HrController::class, 'storeEmployee'])->name('hr.employees.store');
Route::delete('/employees/{id}', [HrController::class, 'destroyEmployee'])->name('hr.employees.destroy');
Route::post('/attendance', [HrController::class, 'markAttendance'])->name('hr.attendance.mark');

Route::get('/todo/create', [ToDoController::class, 'create'])->name('essentials.todo.create');
Route::post('/todo', [ToDoController::class, 'store'])->name('essentials.todo.store');
Route::post('/todo/{id}/toggle', [ToDoController::class, 'toggle'])->name('essentials.todo.toggle');
