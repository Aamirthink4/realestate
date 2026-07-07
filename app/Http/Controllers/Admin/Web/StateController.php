<?php

namespace App\Http\Controllers\Admin\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;

class StateController extends Controller
{
    public function index(Request $request)
    {
        $states = State::where(function ($q) use ($request) {
            if ($request->search) {
                $q->where('state_name', 'like', '%' . $request->search . '%');
            }
        })
            ->latest()
            ->paginate(10);

        if ($request->ajax()) {
            return view('admin.realstate.state.partials.table', compact('states'))->render();
        }
        return view('admin.realstate.state.index', compact('states'));
    }

    public function create()
    {
        return view('admin.realstate.state.create-edit');
    }

   public function store(Request $request)
{

    $request->validate([
        'state_name' => 'required|unique:states,state_name',
    ]);

    State::create([
        'state_name' => $request->state_name,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.states.index')
        ->with('success', 'State added successfully');
}


    public function edit(string $id)
    {
        $state = State::find($id);
        return view('admin.realstate.state.create-edit', compact('state'));
    }

    public function update(Request $request, string $id)
    {
        $state = State::findOrFail($id);
        $request->validate([
            'state_name' => 'required|unique:states,state_name,' . $state->id,
            'state_code' => 'nullable|max:10',
        ]);

        $state->update($request->all());

        return redirect()->route('admin.states.index')
            ->with('success', 'State updated successfully');
    }

    public function destroy(State $state)
    {
        $state->delete();

        return redirect()->route('admin.states.index')
            ->with('success', 'State deleted successfully');
    }
}
