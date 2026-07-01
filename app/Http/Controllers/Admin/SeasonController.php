<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Season;

class SeasonController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'series_id' => 'required',
            'title' => 'required'
        ]);

        Season::create($request->all());

        return back()->with('success', 'Season added');
    }

    public function update(Request $request, $id)
    {
        $season = Season::findOrFail($id);
        $season->update($request->all());

        return back()->with('success', 'Season updated');
    }

    public function destroy($id)
    {
        Season::findOrFail($id)->delete();
        return back()->with('success', 'Season deleted');
    }
}
