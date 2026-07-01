<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Episode;

class EpisodeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'season_id' => 'required',
            'title' => 'required',
            'video' => 'required'
        ]);

        Episode::create($request->all());

        return back()->with('success', 'Episode added');
    }

    public function update(Request $request, $id)
    {
        $episode = Episode::findOrFail($id);
        $episode->update($request->all());

        return back()->with('success', 'Episode updated');
    }

    public function destroy($id)
    {
        Episode::findOrFail($id)->delete();
        return back()->with('success', 'Episode deleted');
    }
}