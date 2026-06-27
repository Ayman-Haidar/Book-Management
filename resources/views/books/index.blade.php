@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <h1 class="page-title">Books</h1>

    <div class="toolbar">
        <a href="{{ route('books.create') }}" class="btn btn-primary">+ Create Book</a>

        <form action="{{ route('books') }}" method="GET" class="toolbar__search">
            <x-input1 name="search" id="search" placeholder="Search by title or author" />
            <x-button1 type="submit" class="btn btn-secondary">Search</x-button1>
        </form>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Published Year</th>
                    <th>Cover Color</th>
                    <th>Cover Format</th>
                    <th>Categories</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->published_year }}</td>
                        <td>{{ $book->cover->color ?? 'N/A' }}</td>
                        <td>{{ $book->cover->format ?? 'N/A' }}</td>
                         <td>{{ $book->categories->pluck('name')->join(', ') ?: 'N/A' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-info">Show</a>   <form action="{{ route('books.delete', $book) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button1 type="submit" class="btn btn-sm btn-outline-danger">Delete</x-button1>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--muted); padding:28px;">
                            No books yet. Use “Create Book” to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $books->links() }}
    </div>
@endsection
