<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\MyList;
use Illuminate\Support\Facades\Auth;
use App\Models\WatchHistory;


class MovieController extends Controller
{
    
    public function show($id)
    {
        $movie = Movie::with('categories')->findOrFail($id);
        $related = Movie::where('id', '!=', $movie->id)
        ->take(10)
        ->get();
        $isInList = MyList::where('user_id', Auth::id())
        ->where('movie_id', $id)
        ->exists();

        return view('user.movie', compact('movie', 'related', 'isInList'));
    }

    public function player($id)
    {
        $movie = Movie::findOrFail($id);

        $progress = WatchHistory::where('user_id', Auth::id())
        ->where('movie_id', $id)
        ->value('progress');

        return view('user.player', compact('movie', 'progress'));
    }
    public function search(Request $request)
    {
        $query = $request->q;

        $movies = \App\Models\Movie::where('title', 'LIKE', "%$query%")->get();

        return view('user.search', compact('movies', 'query'));
    }
    public function myList()
    {
        $movies = MyList::where('user_id', Auth::id())
            ->with('movie')
            ->get();

        return view('user.mylist', compact('movies'));
    }
    public function addToList($id)
    {
        MyList::firstOrCreate([
            'user_id' => Auth::id(),
            'movie_id' => $id
        ]);

        return back()->with('success', 'Added to My List');
    }
    public function removeFromList($id)
    {
        MyList::where('user_id', Auth::id())
            ->where('movie_id', $id)
            ->delete();

        return back()->with('success', 'Removed from My List');
    }
    public function saveProgress(Request $request)
    {
        WatchHistory::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'movie_id' => $request->movie_id
            ],
            [
                'progress' => $request->progress
            ]
        );

        return response()->json(['status' => 'saved']);
    }
}
