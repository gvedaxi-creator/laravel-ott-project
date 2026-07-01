<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'duration' => 'required|numeric',
            'video_quality' => 'required',
            'screens' => 'required|numeric',
        ]);

        \App\Models\Plan::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration,
            'video_quality' => $request->video_quality,
            'screens' => $request->screens,
            'is_ad_free' => $request->has('is_ad_free') ? 1 : 0,
        ]);

        return redirect('/plans')->back()->with('success', 'Plan created!');
    }

    public function edit($id)
    {
        $plan = Plan::findOrFail($id);
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $plan->update($request->all());

        return redirect()->route('admin.plans.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Plan::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
