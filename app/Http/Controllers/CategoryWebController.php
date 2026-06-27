<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryWebController extends Controller
{
   public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $storeCategoryRequest)
    {
        $validated = $storeCategoryRequest->validated();

        Category::create($validated);

        return redirect()->route('categories');
    }

    public function delete(Category $category)
    {
        $category->delete();

        return redirect()->route('categories');
    }
}
