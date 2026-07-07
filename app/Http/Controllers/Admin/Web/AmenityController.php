<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Amenity;

class AmenityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $amenities = Amenity::query()
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();


        if ($request->ajax()) {
            return view('admin.realstate.amenity.partials.table', compact('amenities'))->render();
        }
        return view('admin.realstate.amenity.index', compact('amenities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.realstate.amenity.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name',
            'status' => 'nullable|boolean'
        ]);

        Amenity::create($request->only('name', 'status'));

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Amenity created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $amenity = Amenity::find($id);
        return view('admin.realstate.amenity.create-edit', compact('amenity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Amenity $amenity)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name,' . $amenity->id,
            'status' => 'required|boolean'
        ]);

        $amenity->update($request->only('name', 'icon', 'status'));

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Amenity updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Amenity $amenity)
    {
        $amenity->delete();

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Amenity deleted successfully');
    }
}
