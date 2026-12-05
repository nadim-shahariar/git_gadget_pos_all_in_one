<?php

use Modules\Hms\Http\Controllers\HotelController;

Route::get('/', [HotelController::class, 'index'])->name('hms.index');
Route::post('/rooms', [HotelController::class, 'storeRoom'])->name('hms.rooms.store');
Route::post('/rooms/{id}/status', [HotelController::class, 'setRoomStatus'])->name('hms.rooms.status');
Route::post('/bookings', [HotelController::class, 'storeBooking'])->name('hms.bookings.store');
Route::post('/bookings/{id}/advance', [HotelController::class, 'advanceBooking'])->name('hms.bookings.advance');
