<?php

use Modules\Gym\Http\Controllers\GymController;

Route::get('/', [GymController::class, 'index'])->name('gym.index');

Route::post('/plans', [GymController::class, 'storePlan'])->name('gym.plans.store');
Route::delete('/plans/{id}', [GymController::class, 'destroyPlan'])->name('gym.plans.destroy');

Route::post('/members', [GymController::class, 'storeMember'])->name('gym.members.store');
Route::post('/members/{id}/renew', [GymController::class, 'renewMember'])->name('gym.members.renew');
Route::delete('/members/{id}', [GymController::class, 'destroyMember'])->name('gym.members.destroy');
