<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    // Show all reviews
    public function index()
    {
        $reviews = Review::with(['user', 'movie'])->latest()->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    // Delete review
    public function destroy($id)
    {
        Review::findOrFail($id)->delete();
        return back()->with('success', 'Review deleted successfully');
    }
}
