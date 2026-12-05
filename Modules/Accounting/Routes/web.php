<?php

use Modules\Accounting\Http\Controllers\AccountingController;

Route::get('/', [AccountingController::class, 'index'])->name('accounting.index');
Route::post('/accounts', [AccountingController::class, 'storeAccount'])->name('accounting.accounts.store');
Route::post('/journals', [AccountingController::class, 'storeJournal'])->name('accounting.journals.store');
Route::get('/ledger/{account_id}', [AccountingController::class, 'ledger'])->name('accounting.ledger');
