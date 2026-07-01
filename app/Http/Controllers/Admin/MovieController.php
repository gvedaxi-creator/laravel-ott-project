<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Category;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('categories')->latest()->get();
        $categories = Category::all();
        return view('admin.movies.index', compact('movies', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.movies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'categories' => 'required|array',
            'poster' => 'required|mimes:jpeg,png,jpg,avif,webp|max:5120', 
            'video' => 'required|mimes:mp4,mkv,avi|max:204800' 
        ]);

        $poster = $request->file('poster')->store('posters', 'public');
        $video = $request->file('video')->store('videos', 'public');

        $movie = Movie::create([
            'title' => $request->title,
            'description' => $request->description,
            'poster' => $poster,
            'video' => $video
        ]);

        $movie->categories()->attach($request->categories);

        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Movie added successfully'], 200);
        }

        return back()->with('success', 'Movie added');
    }

    public function edit($id)
    {
        $movie = Movie::with('categories')->findOrFail($id);
        $categories = Category::all();
        return view('admin.movies.edit', compact('movie', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'categories' => 'required|array'
        ]);

        if ($request->hasFile('poster')) {
            $poster = $request->file('poster')->store('posters', 'public');
            $movie->poster = $poster;
        }

        if ($request->hasFile('video')) {
            $video = $request->file('video')->store('videos', 'public');
            $movie->video = $video;
        }

        $movie->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);
        
        $movie->categories()->sync($request->categories);

        return redirect()->route('admin.movies.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        
        // Clean up relationships
        $movie->categories()->detach();
        
        // Optionally delete files from storage here
        // Storage::disk('public')->delete([$movie->poster, $movie->video]);

        $movie->delete();

        return back()->with('success', 'Deleted');
    }
}