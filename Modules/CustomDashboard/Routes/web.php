<?php

use Modules\CustomDashboard\Http\Controllers\WidgetController;

Route::get('/', [WidgetController::class, 'index'])->name('widgets.index');
Route::post('/toggle', [WidgetController::class, 'toggle'])->name('widgets.toggle');
