<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\BookWebController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('books', [BookWebController::class,'index'])->name('books');
Route::get('books/create', [BookWebController::class,'create'])->name('books.create');
Route::get('books/{book}/edit', [BookWebController::class,'edit'])->name('books.edit');
Route::delete('books/{book}', [BookWebController::class,'delete'])->name('books.delete');
Route::put('books/{book}', [BookWebController::class,'update'])->name('books.update');
Route::post('books', [BookWebController::class,'store'])->name('books.store');
Route::get('books/{book}/show',[BookWebController::class,'show'])->name('books.show');

Route::get('/home', function () {
    return view('home');
});
