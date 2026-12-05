<?php

use Modules\Essentials\Http\Controllers\HrController;

Route::get('/', [HrController::class, 'index'])->name('hr.index');
Route::post('/employees', [HrController::class, 'storeEmployee'])->name('hr.employees.store');
Route::delete('/employees/{id}', [HrController::class, 'destroyEmployee'])->name('hr.employees.destroy');
Route::post('/attendance', [HrController::class, 'markAttendance'])->name('hr.attendance.mark');
