<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function store( StoreBookRequest $storeBookRequest,Book $book)
    {
        $validated = $storeBookRequest->validated();
        $book->create($validated);

    }
    public function update(UpdateBookRequest $updateBookRequest, Book $book)
    {
        $validated = $updateBookRequest->validated();
        $book->update($validated);
        return $book;
    }
    public function destroy(Book $book)
    {
        $book->delete();
    }
    public function show(Book $book)
    {
        return $book;
    }
    public function index()
    {
        return Book::all();
    }

    
}
