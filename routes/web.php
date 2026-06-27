<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\BookWebController;
use \App\Http\Controllers\CategoryWebController;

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

Route::get('categories', [CategoryWebController::class,'index'])->name('categories');
Route::get('categories/create', [CategoryWebController::class,'create'])->name('categories.create');
Route::post('categories', [CategoryWebController::class,'store'])->name('categories.store');
Route::delete('categories/{category}', [CategoryWebController::class,'delete'])->name('categories.delete');


Route::get('/home', function () {
    return view('home');
});
