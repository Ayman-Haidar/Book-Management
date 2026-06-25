<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Reviews;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Reviews $reviews)
    {
        $validated = $request->validated();
        $reviews->create($validated);

    }
    public function update(UpdateReviewRequest $request, Reviews $reviews)
    {
        $validated = $request->validated();
        $reviews->update($validated);
    }
    public function destroy(Reviews $reviews)
    {
        $reviews->delete();
    }

    public function show(Reviews $reviews)
    {
        return $reviews;
    }


    public function index()
    {
        return Reviews::all();
    }
}
