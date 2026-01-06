<?php

use App\Http\Controllers\LoanController;

Route::middleware('auth')->group(function () {
    Route::post('/borrow/{item}', [LoanController::class, 'borrow']);
    Route::post('/return/{loan}', [LoanController::class, 'return']);
});
