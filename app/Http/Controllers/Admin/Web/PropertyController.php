<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\State;
use App\Models\City;
use App\Models\Area;
use App\Models\Amenity;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $properties = Property::with(['state', 'city', 'area'])
            ->where('status', 1)
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('property_type', 'like', '%' . $request->search . '%')
                        ->orWhere('property_purpose', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();


        if ($request->ajax()) {
            return view('admin.realstate.property.partials.table', compact('properties'))->render();
        }
        return view('admin.realstate.property.index', compact('properties'));
    }

    public function create()
    {
        $states = State::orderBy('state_name')->get();
        $cities = collect();
        $areas  = collect();
        $amenities = Amenity::orderBy('name')->get();
        return view('admin.realstate.property.create-edit', compact('states', 'cities', 'areas', 'amenities'));
    }

    public function store(Request $request)
    {

        $rules = [
            'state_id'          => 'required|exists:states,id',
            'city_id'           => 'required|exists:cities,id',
            'area_id'           => 'required|exists:areas,id',
            'title'             => 'required|string|max:255',
            'slug'              => 'required|string|max:255|unique:properties,slug',
            'property_purpose'  => 'required|in:sell,rent',
            'property_type'     => 'required|in:apartment,villa,plot,commercial',
            'price'             => 'required|numeric|min:0',
            'price_type'        => 'required|in:fixed,negotiable',
            'area_size'         => 'required|numeric|min:0',
            'area_unit'         => 'required|in:Sqft,Sqm',
            'facing'            => 'required|in:east,west,north,south',
            'ownership_type'    => 'required|in:freehold,leasehold',
            'property_age'      => 'nullable|integer|min:0',
            'description'       => 'required|string',
            'address'           => 'required|string',
            'is_featured'       => 'required|boolean',
            'property_status'   => 'required|in:0,1,2',
            'amenities'   => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',

            'images'            => 'nullable|array',
            'images.*'          => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'nearby_places'   => 'nullable|array',
            'nearby_places.*' => 'nullable|string|max:255',

            'nearby_types'   => 'nullable|array',
            'nearby_types.*' => 'nullable|string|max:100'
        ];

        if (in_array($request->property_type, ['apartment', 'villa']) && $request->property_purpose === 'rent') {
            $rules += [
                'available_for'  => 'required|in:family,bachelors,anyone',
                'available_from' => 'required|date',
            ];
        }

        if ($request->property_type === 'commercial' && $request->property_purpose === 'rent') {
            $rules += [
                'lease_duration'   => 'required|string|max:50',
                'security_deposit' => 'required|numeric|min:0',
            ];
        }

        if (in_array($request->property_type, ['apartment', 'villa', 'commercial'])) {
            $rules += [
                'furnishing' => 'nullable|in:furnished,semifurnished,unfurnished,bare_shell',
            ];
        }


        if (in_array($request->property_type, ['apartment', 'villa'])) {
            $rules += [
                'bedrooms'  => 'required|integer|min:0',
                'kitchens'  => 'required|integer|min:0',
                'bathrooms' => 'required|integer|min:0',
                'balconies' => 'nullable|integer|min:0',
                'floors'    => 'nullable|integer|min:0',
                'parking'   => 'required|boolean',
                'lift'      => 'required|boolean',
            ];
        }

        if ($request->property_type === 'commercial') {
            $rules += [
                'office_type'        => 'required|in:shop,office,warehouse',
                'commercial_parking' => 'nullable|boolean',
            ];
        }

        if ($request->property_type === 'plot') {
            $rules += [
                'plot_type'             => 'required|in:residential,commercial,agricultural',
                'water_available'       => 'required|boolean',
                'electricity_available' => 'required|boolean',
            ];
        }

        $validated = $request->validate($rules);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->extension();

                $image->storeAs('properties', $imageName, 'public');

                $imagePaths[] = $imageName;
            }
        }

        $validated['images'] = $imagePaths;

        if ($validated['property_type'] !== 'plot') {
            $validated['plot_type'] = null;
            $validated['water_available'] = null;
            $validated['electricity_available'] = null;
        }

        if (!in_array($validated['property_type'], ['apartment', 'villa'])) {
            $validated['bedrooms'] = null;
            $validated['kitchens'] = null;
            $validated['bathrooms'] = null;
            $validated['balconies'] = null;
            $validated['floors'] = null;
            $validated['parking'] = null;
            $validated['lift'] = null;
        }

        if ($validated['property_type'] !== 'commercial') {
            $validated['office_type'] = null;
            $validated['commercial_parking'] = null;
        }

        // new added code 
        if ($validated['property_purpose'] !== 'rent') {
            $validated['available_for']   = null;
            $validated['available_from']  = null;
            $validated['lease_duration']  = null;
            $validated['security_deposit'] = null;
        }

        if (in_array($validated['property_type'], ['apartment', 'villa'])) {
            $validated['lease_duration']   = null;
            $validated['security_deposit'] = null;
        }

        if ($validated['property_type'] === 'commercial') {
            $validated['available_for']  = null;
            $validated['available_from'] = null;
        }

        if (!in_array($validated['property_type'], ['apartment', 'villa', 'commercial'])) {
            $validated['furnishing'] = null;
        }

        // Property::create($validated);
        $property = Property::create($validated);

        if ($request->filled('amenities')) {
            $property->amenities()->attach($request->amenities);
        }

        if ($request->has('nearby_places')) {

            foreach ($request->nearby_places as $key => $place) {

                if (!empty(trim($place))) {

                    $property->nearbyPlaces()->create([
                        'place_name' => $place,
                        'place_type' => $request->nearby_types[$key] ?? null,
                    ]);
                }
            }
        }


        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property created successfully');
    }

    public function edit($id)
    {
        $property = Property::with(['state', 'city', 'area'])->findOrFail($id);

        $states = State::orderBy('state_name')->get();

        $cities = City::where('state_id', $property->state_id)
            ->orderBy('city_name')
            ->get();

        $areas = Area::where('city_id', $property->city_id)
            ->orderBy('area_name')
            ->get();

        $amenities = Amenity::orderBy('name')->get();

        return view('admin.realstate.property.create-edit', compact(
            'property',
            'states',
            'cities',
            'areas',
            'amenities'
        ));
    }


    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $property = Property::findOrFail($id);

        $rules = [
            'state_id'          => 'required|exists:states,id',
            'city_id'           => 'required|exists:cities,id',
            'area_id'           => 'nullable|exists:areas,id',

            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:properties,slug,' . $property->id,

            'property_purpose'  => 'required|in:sell,rent',
            'property_type'     => 'required|in:apartment,villa,plot,commercial',

            'price'             => 'required|numeric|min:0',
            'price_type'        => 'nullable|in:fixed,negotiable',
            'area_size'         => 'nullable|numeric|min:0',
            'area_unit'         => 'nullable|in:Sqft,Sqm',

            'facing'            => 'required|in:east,west,north,south',
            'ownership_type'    => 'required|in:freehold,leasehold',
            'property_age'      => 'nullable|integer|min:0',

            'description'       => 'nullable|string',
            'address'           => 'nullable|string',

            'is_featured'       => 'nullable|boolean',
            'property_status'   => 'required|in:0,1,2',

            'amenities'   => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',

            'images'            => 'nullable|array',
            'images.*'          => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'nearby_places'   => 'nullable|array',
            'nearby_places.*' => 'nullable|string|max:255',

            'nearby_types'   => 'nullable|array',
            'nearby_types.*' => 'nullable|string|max:100',
        ];

        //new code added
        if (in_array($request->property_type, ['apartment', 'villa']) && $request->property_purpose === 'rent') {
            $rules += [
                'available_for'  => 'required|in:family,bachelors,anyone',
                'available_from' => 'required|date',
            ];
        }

        if ($request->property_type === 'commercial' && $request->property_purpose === 'rent') {
            $rules += [
                'lease_duration'   => 'required|string|max:50',
                'security_deposit' => 'required|numeric|min:0',
            ];
        }

        if (in_array($request->property_type, ['apartment', 'villa', 'commercial'])) {
            $rules += [
                'furnishing' => 'nullable|in:furnished,semifurnished,unfurnished,bare_shell',
            ];
        }


        if (in_array($request->property_type, ['apartment', 'villa'])) {
            $rules += [
                'kitchens'  => 'required|integer|min:0',
                'bedrooms'  => 'required|integer|min:0',
                'bathrooms' => 'required|integer|min:0',
                'balconies' => 'nullable|integer|min:0',
                'floors'    => 'nullable|integer|min:0',
                'parking'   => 'required|boolean',
                'lift'      => 'required|boolean',
            ];
        }

        if ($request->property_type === 'commercial') {
            $rules += [
                'office_type'        => 'required|in:shop,office,warehouse',
                'commercial_parking' => 'nullable|boolean',
            ];
        }

        if ($request->property_type === 'plot') {
            $rules += [
                'plot_type'             => 'required|in:residential,commercial,agricultural',
                'water_available'       => 'required|boolean',
                'electricity_available' => 'required|boolean',
            ];
        }



        $validated = $request->validate($rules);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // $existingImages = is_array($property->images)
        //     ? $property->images
        //     : json_decode($property->images, true) ?? [];

        // if ($request->hasFile('images')) {
        //     foreach ($request->file('images') as $image) {
        //         $imageName = time() . '_' . uniqid() . '.' . $image->extension();

        //         $image->storeAs('properties', $imageName, 'public');

        //         $existingImages[] = $imageName;
        //     }
        // }

        // $validated['images'] = $existingImages;

        $existingImages = $property->images ?? [];
        $newImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $name = time() . '_' . uniqid() . '.' . $image->extension();
                $image->storeAs('properties', $name, 'public');
                $newImages[] = $name;
            }
        }

        $validated['images'] = array_merge($existingImages, $newImages);

        if ($validated['property_type'] !== 'plot') {
            $validated['plot_type'] = null;
            $validated['water_available'] = null;
            $validated['electricity_available'] = null;
        }

        if (!in_array($validated['property_type'], ['apartment', 'villa'])) {
            $validated['kitchens'] = null;
            $validated['bedrooms'] = null;
            $validated['bathrooms'] = null;
            $validated['balconies'] = null;
            $validated['floors'] = null;
            $validated['parking'] = null;
            $validated['lift'] = null;
        }

        if ($validated['property_type'] !== 'commercial') {
            $validated['office_type'] = null;
            $validated['commercial_parking'] = null;
        }

        //new code added
        if ($validated['property_purpose'] !== 'rent') {
            $validated['available_for']   = null;
            $validated['available_from']  = null;
            $validated['lease_duration']  = null;
            $validated['security_deposit'] = null;
        }

        if (in_array($validated['property_type'], ['apartment', 'villa'])) {
            $validated['lease_duration']   = null;
            $validated['security_deposit'] = null;
        }

        if ($validated['property_type'] === 'commercial') {
            $validated['available_for']  = null;
            $validated['available_from'] = null;
        }

        if (!in_array($validated['property_type'], ['apartment', 'villa', 'commercial'])) {
            $validated['furnishing'] = null;
        }

        $property->update($validated);

        if($request->has('amenities')) {
            $property->amenities()->sync($request->amenities);
        } else {
            $property->amenities()->detach();
        }

        $property->nearbyPlaces()->delete();
        if($request->has('nearby_places')) {

            foreach ($request->nearby_places as $key => $place) {

                if (!empty(trim($place))) {

                    $property->nearbyPlaces()->create([
                        'place_name' => $place,
                        'place_type' => $request->nearby_types[$key] ?? null,
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property updated successfully');
    }


    public function deleteImage(Property $property, $image)
    {

        $images = is_array($property->images)
            ? $property->images
            : json_decode($property->images, true);


        if (!$images) {
            return back()->with('error', 'No images found');
        }

        $images = array_values(array_filter($images, function ($img) use ($image) {
            return $img !== $image;
        }));

        $imagePath = 'properties/' . $image;

        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        $property->update([
            'images' => $images
        ]);

        return back()->with('success', 'Image deleted successfully');
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $property->update([
            'status' => 0
        ]);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property deleted successfully');
    }

    public function search(Request $request)
    {
        $search = $request->get('q');

        $properties = Property::query()
            ->where('status', 1)
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            })
            ->limit(20)
            ->get();

        return response()->json([
            'results' => $properties->map(function ($property) {
                return [
                    'id'   => $property->id,
                    'text' => $property->title,
                ];
            }),
        ]);
    }
}
