<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Category; 
use App\Models\WatchHistory;   

class HomeController extends Controller
{
    public function index()
    {
        $featured = Movie::latest()->first();

        $categories = Category::with('movies')->get();
        $continueWatching = WatchHistory::with('movie')
        ->where('user_id', auth()->id())
        ->where('progress', '>', 0)
        ->get();

        return view('user.home', compact('featured', 'categories', 'continueWatching'));
    }
}
