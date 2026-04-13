<?php


use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::resource('books', BookController::class);
Route::get('/books-preview', [BookController::class, 'preview'])->name('books.preview');
Route::get('/books-keep', [BookController::class, 'keepSpecific'])->name('books.keep');