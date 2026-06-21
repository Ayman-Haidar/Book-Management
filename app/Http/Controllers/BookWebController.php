<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookWebController extends Controller
{
    public function index(Request $request)
    {
        // $search = $request->input('search');
        // $books = Book::when($search, function ($query, $search) {
        //     return $query->where('title', 'like', "%{$search}%")
        //                  ->orWhere('author', 'like', "%{$search}%");
        // })->get();

    // $books = Book::query()
    //     ->when($request->search, function ($query) use ($request) {
    //         $query->where('title', 'like', '%' . $request->search . '%')
    //               ->orWhere('author', 'like', '%' . $request->search . '%');
    //     })
    //     ->paginate(3);

        // $books = Book::query()
        //         ->when($request->input('search'), fn ($query, $search) =>
        //           $query->where('title', 'like', "%{$search}%")
        //               ->orWhere('author', 'like', "%{$search}%")
        //           )
        //               ->paginate(3);

             $search = $request->input('search');

            $books = Book::query()
                    ->when($search, function ($query, $search) {
                     return $query->where('title', 'like', '%' . $search . '%')
                             ->orWhere('author', 'like', '%' . $search . '%');
                              })
                            ->paginate(3);


        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function delete(Book $book)
    {
        $book->delete();
        return redirect()->route('books');
    }

    public function update(UpdateBookRequest $updateBookRequest, Book $book)
    {
        $validated = $updateBookRequest->validated();
        $book->update($validated);
        return redirect()->route('books');
    }
    public function store(StoreBookRequest $storeBookRequest, Book $book)
    {
        $validated = $storeBookRequest->validated();
        Book::create($validated);
        return redirect()->route('books');
    }


}
