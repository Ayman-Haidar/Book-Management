@extends('layouts.app')

@section('title', 'Create Book')

@section('content')
    <h1 class="page-title">Create Book</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <x-input1 name="title" id="title" value="{{ old('title') }}" />
        </div>
        <div class="mb-3">
            <label for="author" class="form-label">Author</label>
            <x-input1 name="author" id="author" value="{{ old('author') }}" />
        </div>
        <div class="mb-3">
            <label for="published_year" class="form-label">Published Year</label>
            <x-input1 name="published_year" id="published_year" value="{{ old('published_year') }}" />
        </div>

        <div class="actions">
            <x-button1 type="submit" class="btn btn-primary">Create</x-button1>
            <a href="{{ route('books') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
