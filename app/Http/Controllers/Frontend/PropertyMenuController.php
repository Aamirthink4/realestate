<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\City;
use App\Models\State;
use App\Models\Area;
use App\Models\RecentSearch;
use Auth;

class PropertyMenuController extends Controller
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

        if ($request->filled('property_purpose')) {
            $query->where('property_purpose', $request->property_purpose);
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

        if ($request->filled('bedrooms')) {
            if ($request->bedrooms == 4) {
                $query->where('bedrooms', '>=', 4);
            } else {
                $query->where('bedrooms', $request->bedrooms);
            }
        }

        if ($request->filled('budget')) {
            $budget = explode('-', $request->budget);
            $query->whereBetween('price', [$budget[0], $budget[1]]);
        }

        $properties = $query
            ->latest()
            ->get()
            ->groupBy('property_type');

        $cities = City::orderBy('city_name')->get();
        $states = State::orderBy('state_name')->get();

        return view('frontend.pages.properties', compact(
            'properties',
            'cities',
            'states'
        ));
    }
}