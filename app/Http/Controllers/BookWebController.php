<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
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
            ->with('cover', 'categories')
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', '%'.$search.'%')
                    ->orWhere('author', 'like', '%'.$search.'%');
            })
            ->paginate(3);

        return view('books.index', compact('books'));
    }

    public function create()
    {   $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    public function edit(Book $book)
    {       $categories = Category::all();

          return view('books.edit', compact('book', 'categories'));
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
       $book->cover()->updateOrCreate([], [
        'color' => $updateBookRequest->input('color'),
        'format' => $updateBookRequest->input('format'),
        ]);
         $book->categories()->sync($updateBookRequest->input('categories', []));

        return redirect()->route('books');
    }

    public function store(StoreBookRequest $storeBookRequest)
    {
        $validated = $storeBookRequest->validated();

        $book = Book::create($validated);
        $book->cover()->create([
            'color' => $storeBookRequest->input('color'),
            'format' => $storeBookRequest->input('format'),
        ]);
         $book->categories()->attach($storeBookRequest->input('categories', []));

        return redirect()->route('books');
    }

    public function show(Book $book)
    {
        $book->load('cover', 'review', 'categories');


        return view('books.show', compact('book'));


    }
}
