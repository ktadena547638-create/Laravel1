<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookBorrowController;

Route::get('/', function () {
    return redirect()->route('book_borrows.index');
});

Route::resource('book_borrows', BookBorrowController::class);
