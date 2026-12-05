<?php

use Modules\Crm\Http\Controllers\CrmController;

Route::get('/', [CrmController::class, 'index'])->name('crm.index');
Route::post('/leads', [CrmController::class, 'store'])->name('crm.leads.store');
Route::post('/leads/{id}/status', [CrmController::class, 'updateStatus'])->name('crm.leads.status');
Route::delete('/leads/{id}', [CrmController::class, 'destroy'])->name('crm.leads.destroy');
