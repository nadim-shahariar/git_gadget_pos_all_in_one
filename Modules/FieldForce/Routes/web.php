<?php

use Modules\FieldForce\Http\Controllers\VisitController;

Route::get('/', [VisitController::class, 'index'])->name('fieldforce.index');
Route::post('/reps', [VisitController::class, 'storeRep'])->name('fieldforce.reps.store');
Route::post('/visits', [VisitController::class, 'storeVisit'])->name('fieldforce.visits.store');
