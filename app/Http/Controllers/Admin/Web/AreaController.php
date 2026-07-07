<?php

namespace App\Http\Controllers\Admin\web;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\State;
use App\Models\City;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index(Request $request)
    {
        $areas = Area::with('city')
            ->when($request->search, function ($q) use ($request) {
                $q->where('area_name', 'like', '%' . $request->search . '%');
            })
            ->paginate(10);

        if ($request->ajax()) {
            return view('admin.realstate.area.partials.table', compact('areas'))->render();
        }

        return view('admin.realstate.area.index', compact('areas'));
    }

    public function create()
    {
        $states = State::where('status', 1)->get();
        return view('admin.realstate.area.create-edit', compact('states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'state_id'   => 'required|exists:states,id',
            'city_id'   => 'required|exists:cities,id',
            'area_name' => 'required|string|max:255',
        ]);

        Area::create($request->all());

        return redirect()->route('admin.areas.index')
            ->with('success', 'Area created successfully');
    }

    public function edit(Area $area)
    {
        $states = State::where('status', 1)->get();
        return view('admin.realstate.area.create-edit', compact('area','states'));
    }

    public function update(Request $request, Area $area)
    {
        $request->validate([
            'state_id'   => 'required|exists:states,id',
            'city_id'   => 'required|exists:cities,id',
            'area_name' => 'required|string|max:255',
        ]);

        $area->update($request->all());

        return redirect()->route('admin.areas.index')
            ->with('success', 'Area updated successfully');
    }

    public function destroy(Area $area)
    {
        $area->delete();
        return back()->with('success', 'Area deleted');
    }
}


?>
