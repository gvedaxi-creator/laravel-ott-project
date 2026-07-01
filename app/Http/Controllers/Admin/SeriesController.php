<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Series;
use Illuminate\Support\Facades\Storage;

class SeriesController extends Controller
{
    public function index()
    {
        $series = Series::latest()->get();
        return view('admin.series.index', compact('series'));
    }

    public function create()
    {
        return view('admin.series.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = $request->file('thumbnail')->store('series', 'public');

        Series::create([
            'title' => $request->title,
            'description' => $request->description,
            'thumbnail' => $path
        ]);

        return redirect()->route('admin.series.index')->with('success', 'Series created');
    }

    public function show($id)
    {
        $series = Series::with('seasons.episodes')->findOrFail($id);
        return view('admin.series.show', compact('series'));
    }

    public function edit($id)
    {
        $series = Series::findOrFail($id);
        return view('admin.series.edit', compact('series'));
    }

    public function update(Request $request, $id)
    {
        $series = Series::findOrFail($id);

        if ($request->hasFile('thumbnail')) {
            if ($series->thumbnail) {
                Storage::disk('public')->delete($series->thumbnail);
            }

            $path = $request->file('thumbnail')->store('series', 'public');
            $series->thumbnail = $path;
        }

        $series->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.series.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        $series = Series::findOrFail($id);

        if ($series->thumbnail) {
            Storage::disk('public')->delete($series->thumbnail);
        }

        $series->delete();

        return back()->with('success', 'Deleted');
    }
}