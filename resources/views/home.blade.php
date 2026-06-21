@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1 class="page-title">Welcome to the Book Management System</h1>
    <p class="page-intro">Use the navigation menu to manage your books.</p>

    <div class="actions" style="margin-top:22px;">
        <a href="{{ route('books') }}" class="btn btn-primary">Browse Books</a>
        <a href="{{ route('books.create') }}" class="btn btn-secondary">Add a Book</a>
    </div>
@endsection
