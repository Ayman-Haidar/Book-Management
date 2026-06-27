@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <h1 class="page-title">Categories</h1>

    <div class="toolbar">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Create Category</a>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <div class="actions">
                                <form action="{{ route('categories.delete', $category) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <x-button1 type="submit" class="btn btn-sm btn-outline-danger">Delete</x-button1>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center; color:var(--muted); padding:28px;">
                            No categories yet. Use “Create Category” to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
