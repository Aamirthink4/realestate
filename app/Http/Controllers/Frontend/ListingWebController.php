<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;

class ListingWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $properties = Property::where('status', 1)
            ->latest()
            ->paginate(10);

        return view('frontend.pages.listing', compact('properties'));
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $property = Property::with([
            'state',
            'city',
            'area',
            'user',
            'nearbyPlaces',
            'amenities'
        ])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.pages.property-detail', compact('property'));
    }
}
