<?php

use Modules\AiAssistance\Http\Controllers\AiController;

Route::get('/', [AiController::class, 'index'])->name('ai.index');
Route::post('/generate', [AiController::class, 'generate'])->name('ai.generate');
Route::delete('/drafts/{id}', [AiController::class, 'destroy'])->name('ai.drafts.destroy');
