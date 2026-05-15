<?php
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;

Route::get('/', [BookController::class, 'index']);

Route::resource('books', BookController::class);

Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
Route::get('/books/{book}/edit', [BookController::class, 'edit']);
Route::put('/books/{book}', [BookController::class, 'update']);