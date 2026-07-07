<?php

namespace App\Http\Controllers\Admin\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State;
use App\Models\Area;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $cities = City::where(function ($q) use ($request) {
            if ($request->search) {
                $q->where('city_name', 'like', '%' . $request->search . '%');
            }
        })
            ->latest()
            ->paginate(10);

        if ($request->ajax()) {
            return view('admin.realstate.city.partials.table', compact('cities'))->render();
        }
        return view('admin.realstate.city.index', compact('cities'));
    }

    public function create()
    {
        $states = State::where('status', 1)->get();
        return view('admin.realstate.city.create-edit', compact('states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'state_id'  => 'required|exists:states,id',
            'city_name' => 'required|string',
        ]);

        City::create([
            'state_id'  => $request->state_id,
            'city_name' => $request->city_name,
            'status'    => $request->status ?? 1,
        ]);

        return redirect()->route('admin.cities.index')
            ->with('success', 'City added successfully');
    }

    public function edit(string $id)
    {
        $city = City::find($id);
        $states = State::where('status', 1)->get();
        return view('admin.realstate.city.create-edit', compact('city', 'states'));
    }

    public function update(Request $request, string $id)
    {
        $city = City::findOrFail($id);

        $request->validate([
            'state_id'  => 'required|exists:states,id',
            'city_name' => 'required|string',
        ]);

        $city->update([
            'state_id'  => $request->state_id,
            'city_name' => $request->city_name,
            'status'    => $request->status,
        ]);

        return redirect()->route('admin.cities.index')
            ->with('success', 'City updated successfully');
    }

    public function destroy(State $state)
    {
        $state->delete();

        return redirect()->route('admin.cities.index')
            ->with('success', 'City deleted successfully');
    }

    public function getCities($state_id)
    {
        return City::where('state_id', $state_id)
            ->where('status', 1)
            ->get();
    }

    public function getAreas($cityId)
    {
        return Area::where('city_id', $cityId)
            ->orderBy('area_name')
            ->get();
    }
}
