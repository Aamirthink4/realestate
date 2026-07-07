<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;

class UserPlanController extends Controller
{
    public function index()
    {
        $plans = Plan::where('is_free', 0)
            ->latest()
            ->paginate(10);
        return view('admin.realstate.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.realstate.plans.create-edit');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'property_limit' => 'required|integer',
            'price' => 'required|numeric',
            'duration_days' => 'nullable|integer',
        ]);

        Plan::create($request->all());

        return redirect()->route('admin.userplans.index')
            ->with('success', 'Plan Created Successfully');
    }


    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $plan = Plan::findOrFail($id);
        return view('admin.realstate.plans.create-edit', compact('plan'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'property_limit' => 'required|integer',
            'price' => 'required|numeric',
            'duration_days' => 'nullable|integer',
        ]);

        $plan = Plan::findOrFail($id);

        $plan->update($request->all());

        return redirect()->route('admin.userplans.index')
            ->with('success', 'Plan Updated Successfully');
    }


    public function destroy(string $id)
    {
        $plan = Plan::findOrFail($id);   

        $plan->delete();                

        return back()->with('success', 'Plan Deleted Successfully');
    }
}
