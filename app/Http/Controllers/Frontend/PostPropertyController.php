<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Plan;
use App\Models\UserPlan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PostPropertyController extends Controller
{
    public function create()
    {
        $seller_id = Auth::guard('customer')->id();
        return view('frontend.pages.post_property');
    }

    public function store(Request $request)
    {
        $user = auth()->guard('customer')->user();

        Log::info('SUBMIT PROPERTY REQUEST DATA', [
            'all' => $request->all(),
            'slug' => $request->slug,
            'title' => $request->title,
            'files' => $request->hasFile('photos'),
        ]);

        $request->validate([
            'title' => 'required',
            'slug'  => 'required|unique:properties,slug',
            'photos.*' => 'image|max:2048'
        ]);

        $images = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $imageName = time() . '_' . uniqid() . '.' . $photo->extension();

                $photo->storeAs('properties', $imageName, 'public');

                $images[] = $imageName;
            }
        }

        $commissionPercentage = 0.25;

        $price = (float) $request->price;

        $commissionAmount = ($price * $commissionPercentage) / 100;

        $activePlan = $user->activePlan()->first();

        $property = Property::create([
            'user_id' => Auth::guard('customer')->id(),

            'property_purpose' => $request->property_purpose,
            'property_type' => $request->property_type,
            'title' => $request->title,
            'slug' => $request->slug,

            'seller_city' => $request->seller_city,
            'seller_locality' => $request->seller_locality,
            'seller_sub_locality' => $request->seller_sub_locality,
            'address' => $request->seller_address,

            'area_size' => $request->area_size,
            'area_unit' => $request->area_unit,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'balconies' => $request->balconies,

            'floors' => $request->floors,
            'availability' => $request->availability,
            'property_age' => $request->property_age,
            'ownership_type' => $request->ownership_type,

            'price' => $request->price,
            'price_type' => $request->price_type,
            'created_by_type' => "seller",
            'description' => $request->description,
            'plan_id' => $activePlan->plan_id,
            'commission_amount' => $commissionAmount,

            'seller_amenities' => $request->amenities ?? [],
            'images' => $images,

            'status' => 0,
        ]);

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

        return response()->json([
            'status' => true,
            'redirect' => route('customer.dashboard'),
            'property_id' => $property->id
        ]);
    }

    public function edit($id)
    {
        $property = Property::findOrFail($id);
        return view('frontend.pages.edit_property', compact('property'));
    }

    public function update(Request $request, $id)
    {
        Log::info('Updating property with ID: ' . $id);
        $property = Property::findOrFail($id);

        // Validate request (optional, for AJAX you can return JSON errors)
        $request->validate([
            'title' => 'required|string',
            'slug' => 'required|string',
            'price' => 'required|numeric',
            'seller_city' => 'required|string',
            'seller_locality' => 'required|string',
            'seller_address' => 'required|string',
            // other validations
        ]);

        // Update basic fields
        $property->title = $request->title;
        $property->slug = $request->slug;
        $property->property_purpose = $request->property_purpose;
        $property->property_type = $request->property_type;
        $property->price = $request->price;
        $property->price_type = $request->price_type;
        $property->seller_city = $request->seller_city;
        $property->seller_locality = $request->seller_locality;
        $property->seller_sub_locality = $request->seller_sub_locality;
        $property->address = $request->seller_address;
        $property->area_size = $request->area_size;
        $property->area_unit = $request->area_unit;
        $property->bedrooms = $request->bedrooms;
        $property->bathrooms = $request->bathrooms;
        $property->balconies = $request->balconies;
        $property->floors = $request->floors;
        $property->availability = $request->availability;
        $property->property_age = $request->property_age;
        $property->ownership_type = $request->ownership_type;
        $property->description = $request->description;
        $property->seller_amenities = $request->amenities ? json_encode($request->amenities) : null;

        // Handle existing images (those not removed)
        $existingImages = $request->existing_images ?? [];
        $newImages = [];

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $imageName = time() . '_' . uniqid() . '.' . $file->extension();
                $file->storeAs('properties', $imageName, 'public');
                $newImages[] = $imageName;
            }
        }

        $finalImages = array_merge($existingImages, $newImages);

        $property->images = $finalImages; // ✅ correct

        $property->save();

        $property->nearbyPlaces()->delete();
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

        // Return JSON for AJAX
        return response()->json([
            'status' => true,
            'redirect' => route('customer.dashboard')
        ]);
    }

    public function show($slug)
    {
        $property = Property::where('slug', $slug)->firstOrFail();

        $property->images = is_array($property->images)
            ? $property->images
            : json_decode($property->images ?? '[]', true);

        $property->seller_amenities = is_array($property->seller_amenities)
            ? $property->seller_amenities
            : json_decode($property->seller_amenities ?? '[]', true);

        $similarProperties = Property::where('user_id', $property->user_id)
            ->where('id', '!=', $property->id)
            ->latest()
            ->take(4)
            ->get();

        foreach ($similarProperties as $item) {
            $item->images = is_array($item->images)
                ? $item->images
                : json_decode($item->images ?? '[]', true);
        }

        return view(
            'frontend.pages.seller-property-detail',
            compact('property', 'similarProperties')
        );
    }


    public function destroy($id)
    {
        $property = Property::where('id', $id)
            ->where('user_id', Auth::guard('customer')->id())
            ->firstOrFail();

        $images = is_array($property->images)
            ? $property->images
            : json_decode($property->images, true);

        if (!empty($images)) {
            foreach ($images as $img) {
                Storage::disk('public')->delete('properties/' . $img);
            }
        }

        $property->nearbyPlaces()->delete();
        $property->delete();

        return response()->json([
            'status' => true,
            'message' => 'Property deleted successfully'
        ]);
    }
}
