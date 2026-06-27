@extends('layouts.app')

@section('title', 'Show Book')

@section('content')
    <h1 class="page-title">{{ $book->title }}</h1>

    <div class="book-details">
        <p><strong>Author:</strong> {{ $book->author }}</p>
        <p><strong>Published Year:</strong> {{ $book->published_year }}</p>
        <p><strong>Available:</strong> {{ $book->is_available ? 'Yes' : 'No' }}</p>

        <hr class="my-4">

        <h3>Cover</h3>
        @if ($book->cover)
            <p class="mb-1"><strong>Color:</strong> {{ $book->cover->color }}</p>
            <p><strong>Format:</strong> {{ $book->cover->format }}</p>
        @else
            <p>No cover information yet.</p>
        @endif

        <hr class="my-4">

        <h3>Categories</h3>
        <div class="mb-3">
            @forelse ($book->categories as $category)
                <span class="badge bg-secondary me-1">{{ $category->name }}</span>
            @empty
                <p class="mb-0">No categories assigned.</p>
            @endforelse
        </div>

        <hr class="my-4">

        <h3>Reviews</h3>
        @forelse ($book->review as $review)
            <div class="review-item mb-3 p-3" style="background:#f8f9fa; border-radius:8px;">
                <p class="mb-1"><strong>{{ $review->reviewer_name }}</strong> — Rate:{{ $review->rating }}/5.0</p>
                <p class="mb-0">{{ $review->comment }}</p>
            </div>
        @empty
            <p>No reviews yet.</p>
        @endforelse
    </div>

    <div class="actions mt-4">
        <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('books') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
