<?php

use Modules\Cms\Http\Controllers\PageController;

Route::get('/{slug}', [PageController::class, 'show'])->name('cms.public');
