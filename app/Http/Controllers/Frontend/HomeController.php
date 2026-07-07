<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\City;
use App\Models\State;
use App\Models\Testimonial;
use App\Models\Area;
use App\Models\RecentSearch;
use App\Models\ViewedProperty;
use Auth;

class HomeController extends Controller
{

   public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        if (
            $customer && $request->hasAny([
                'property_type',
                'bedrooms',
                'budget',
                'state_id',
                'city_id',
                'area_id',
                'address'
            ])
        ) {
            RecentSearch::updateOrCreate(
                [
                    'user_id' => Auth::guard('customer')->id(),
                    'search_url' => $request->fullUrl()
                ],
                [
                    'updated_at' => now()
                ]
            );
        }
        $query = Property::with(['state', 'city', 'area'])
            ->where('status', 1);

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('area_id')) {
            $query->where('area_id', $request->area_id);
        }

        if ($request->filled('address')) {
            $query->where('address', 'LIKE', '%' . $request->address . '%');
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('property_purpose')) {
            $query->where('property_purpose', $request->property_purpose);
        }

        if ($request->filled('bedrooms')) {
            if ($request->bedrooms == 4) {
                $query->where('bedrooms', '>=', 4);
            } else {
                $query->where('bedrooms', $request->bedrooms);
            }
        }

        if (request('budget')) {
            $budget = explode('-', request('budget'));
            $min = $budget[0];
            $max = $budget[1];

            $query->whereBetween('price', [$min, $max]);
        }

        $properties = $query->latest()->get()->groupBy('property_type');

        $cities = City::orderBy('city_name')->get();
        $states = State::orderBy('state_name')->get();
        $testimonials = Testimonial::where('status', 1)->latest()->get();

        return view('frontend.pages.home', compact('properties', 'cities', 'states', 'testimonials'));
    }

    public function allProperties(Request $request)
    {
        $query = Property::with(['state', 'city', 'area'])
            ->where('status', 1);

        if ($request->filled('property_purpose')) {
            $query->where('property_purpose', $request->property_purpose);
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('area_id')) {
            $query->where('area_id', $request->area_id);
        }
        if ($request->filled('address')) {
            $query->where('address', 'LIKE', '%' . $request->address . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            if ($request->bedrooms == 4) {
                $query->where('bedrooms', '>=', 4);
            } else {
                $query->where('bedrooms', $request->bedrooms);
            }
        }

        if (request('budget')) {
            $budget = explode('-', request('budget'));
            $min = $budget[0];
            $max = $budget[1];
            $query->whereBetween('price', [$min, $max]);
        }

        $properties = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $cities = City::orderBy('city_name')->get();

        return view('frontend.pages.home', compact('properties', 'cities'));
    }

    public function propertyDetails($slug)
    {
        $property = Property::with(['state', 'city', 'area', 'latestVideo', 'nearbyPlaces', 'user'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

            if(Auth::guard('customer')->check())
    {
        ViewedProperty::updateOrCreate(
            [
                'user_id' => Auth::guard('customer')->id(),
                'property_id' => $property->id
            ],
            [
                'updated_at' => now()
            ]
        );
    }


        $similarProperties = Property::with(['state', 'city', 'area'])
            ->where('status', 1)
            ->where('id', '!=', $property->id)
            ->where('property_type', $property->property_type)
            // ->where('city_id', $property->city_id) // same city
            ->limit(6)
            ->get();


        // dd($property);

        return view('frontend.pages.property-detail', compact('property', 'similarProperties'));

        // return view('frontend.pages.property-detail', compact('property'));
    }


    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)
            ->where('status', 1)
            ->orderBy('city_name')
            ->get();

        return response()->json($cities);
    }

    public function getAreas($city_id)
    {
        $areas = Area::where('city_id', $city_id)->get();
        return response()->json($areas);
    }
     public function getAddressSuggestions(Request $request)
{
    $query = $request->get('query');   // FIXED

    $state_id = $request->get('state_id');
    $city_id = $request->get('city_id');
    $area_id = $request->get('area_id');

    $addresses = Property::where('address', 'LIKE', '%' . $query . '%')

        ->when($state_id, function ($q) use ($state_id) {
            $q->where('state_id', $state_id);
        })

        ->when($city_id, function ($q) use ($city_id) {
            $q->where('city_id', $city_id);
        })

        ->when($area_id, function ($q) use ($area_id) {
            $q->where('area_id', $area_id);
        })

        ->select('address')
        ->distinct()
        ->limit(10)
        ->get();

    return response()->json($addresses);
}
}
