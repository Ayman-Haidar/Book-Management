@extends('layouts.app')

@section('title', 'Create Category')

@section('content')
    <h1 class="page-title">Create Category</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <x-input1 name="name" id="name" value="{{ old('name') }}" />
        </div>

        <div class="actions">
            <x-button1 type="submit" class="btn btn-primary">Create</x-button1>
            <a href="{{ route('categories') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
