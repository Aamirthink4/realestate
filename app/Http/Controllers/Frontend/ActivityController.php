<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RecentSearch;
use App\Models\City;
use App\Models\State;
use App\Models\Area;
use App\Models\ViewedProperty;
use Carbon\Carbon;
use App\Models\ShortlistedProperty;
use App\Models\PropertyLead;


class ActivityController extends Controller
{
    public function index()
    {
        $recent = RecentSearch::where('user_id', Auth::guard('customer')->id())
            ->latest()
            ->take(20)
            ->get();

        $viewed = ViewedProperty::where('user_id', Auth::guard('customer')->id())
            ->latest()
            ->with('property')
            ->take(3)
            ->get();

        $totalViewed = ViewedProperty::where('user_id', Auth::guard('customer')->id())->count();

        $shortlisted = ShortlistedProperty::where('user_id', Auth::guard('customer')->id())
            ->latest()
            ->with('property')
            ->get();

            $contacted = collect();

        if (Auth::guard('customer')->check()) {
    $contacted = PropertyLead::with('property')
        ->where('email', Auth::guard('customer')->user()->email)
        ->latest()
        ->get()
        ->unique('property_id');
}
            

        $searches = [];

        foreach ($recent as $search) {

            $parsed = parse_url($search->search_url);
            $query = [];

            if (isset($parsed['query'])) {
                parse_str($parsed['query'], $query);
            }

            $city = isset($query['city_id']) ? City::find($query['city_id']) : null;
            $state = isset($query['state_id']) ? State::find($query['state_id']) : null;
            $area = isset($query['area_id']) ? Area::find($query['area_id']) : null;

            $searches[] = [
                'url' => $search->search_url,
                'created_at' => $search->created_at,
                'property_type' => $query['property_type'] ?? null,
                'bedrooms' => $query['bedrooms'] ?? null,
                'budget' => $query['budget'] ?? null,
                'city' => $city->city_name ?? null,
                'state' => $state->state_name ?? null,
                'area' => $area->area_name ?? null,
            ];
        }

        // GROUP BY DATE AFTER PARSING
        $groupedSearches = collect($searches)->groupBy(function ($item) {
            return Carbon::parse($item['created_at'])->format('Y-m-d');
        });
        $totalSearches = count($searches);

        return view('frontend.activity.dashboard', compact('groupedSearches', 'totalSearches', 'viewed', 'totalViewed', 'shortlisted', 'contacted'));
    }

    public function loadMoreViewed(Request $request)
    {
        $offset = $request->offset;

        $viewed = ViewedProperty::where('user_id', Auth::guard('customer')->id())
            ->latest()
            ->with('property')
            ->skip($offset)
            ->take(3)
            ->get();

        return view('frontend.activity.partials.viewed-properties', compact('viewed'))->render();
    }
    public function toggleShortlist(Request $request)
    {
        $userId = Auth::guard('customer')->id();

        $exists = ShortlistedProperty::where('user_id', $userId)
            ->where('property_id', $request->property_id)
            ->first();

        if ($exists) {
            $exists->delete();

            return response()->json([
                'status' => 'removed'
            ]);
        } else {
            ShortlistedProperty::create([
                'user_id' => $userId,
                'property_id' => $request->property_id
            ]);

            return response()->json([
                'status' => 'added'
            ]);
        }
    }
}
