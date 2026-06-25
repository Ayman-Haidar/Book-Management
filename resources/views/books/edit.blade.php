@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <h1 class="page-title">Edit Book</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <x-input1 name="title" id="title" value="{{ old('title', $book->title) }}" />
        </div>
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <x-input1 name="author" id="author" value="{{ old('author', $book->author) }}" />
        </div>

        <div class="actions">
            <x-button1 type="submit" class="btn btn-primary">Update</x-button1>
            <a href="{{ route('books') }}" class="btn btn-secondary">Cancel</a>
        </div>
        <div class="mb-3">
            <label for="published_year" class="form-label">Published Year</label>
            <x-input1 name="published_year" id="published_year" value="{{ old('published_year') }}" />
        </div>
        <div class="mb-3">
            <label for="color" class="form-label">Cover Color</label>
            <x-input1 name="color" id="color" value="{{ old('color') }}" />
        </div>
        <div class="mb-3">
            <select name="format" id="format" class="form-select">
                <option value="">Select Cover Format</option>
                @foreach (App\BookFormatEnum::cases() as $format)
                    <option value="{{ $format->value }}" {{ old('format') === $format->value ? 'selected' : '' }}>
                        {{ $format->value }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>
@endsection
