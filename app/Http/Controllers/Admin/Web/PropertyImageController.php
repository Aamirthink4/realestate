<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\PropertyImage;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $images = PropertyImage::with('property')
            ->where('status', 1)
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('property', function ($query) use ($request) {
                    $query->where('title', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.realstate.propertyImages.partials.table', compact('images'))->render();
        }

        return view('admin.realstate.propertyImages.index', compact('images'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $properties = Property::latest()->get();
        return view('admin.realstate.propertyImages.create-edit', compact('properties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'images' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'required|boolean',
            'status' => 'required|boolean',
        ]);

        foreach ($request->file('images') as $index => $image) {

            $path = $image->store('property-images', 'public');

            PropertyImage::create([
                'property_id' => $request->property_id,
                'image' => $path,
                'is_featured' => $index == 0 ? 1 : 0, // first image featured
                'status' => $request->status,
            ]);
        }

        return redirect()->route('admin.property-images.index')
            ->with('success', 'Property image added successfully');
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
    public function edit(PropertyImage $propertyImage)
    {
        $properties = Property::latest()->get();
        return view('admin.realstate.propertyImages.create-edit', compact('propertyImage', 'properties'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PropertyImage $propertyImage)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'required|boolean',
            'status' => 'required|boolean',
        ]);

        // If new image uploaded → replace old one
        if ($request->hasFile('image')) {

            // Optional: delete old image from storage
            if ($propertyImage->image && \Storage::disk('public')->exists($propertyImage->image)) {
                \Storage::disk('public')->delete($propertyImage->image);
            }

            $propertyImage->image = $request->file('image')
                ->store('property-images', 'public');
        }

        // Ensure only ONE featured image per property
        if ($request->is_featured == 1) {
            PropertyImage::where('property_id', $request->property_id)
                ->where('id', '!=', $propertyImage->id)
                ->update(['is_featured' => 0]);
        }

        // Update remaining fields
        $propertyImage->update([
            'property_id' => $request->property_id,
            'is_featured' => $request->is_featured,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.property-images.index')
            ->with('success', 'Property image updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(PropertyImage $image)
    // {
    //     $image->delete();

    //     return redirect()->route('admin.property-images.index')
    //         ->with('success', 'Property Image deleted successfully');
    // }

    public function destroy($id)
    {
        // echo $id;die;
        $PropertyImage = PropertyImage::findOrFail($id);
        $PropertyImage->update([
            'status' => 0
        ]);

        return redirect()
            ->route('admin.property-images.index')
            ->with('success', 'Property Image deleted successfully');
    }
}
