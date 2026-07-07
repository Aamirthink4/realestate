<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RecentSearch;
use App\Models\ViewedProperty;
use App\Models\ShortlistedProperty;
use App\Models\PropertyLead;


class UserActivityController extends Controller
{
    public function recent()
    {
        $data = RecentSearch::with('user')->latest()->paginate(10);
        return view('admin.realstate.activity.recent', compact('data'));
    }

    public function viewed()
    {
        $data = ViewedProperty::with('property', 'user')->latest()->paginate(10);
        return view('admin.realstate.activity.viewed', compact('data'));
    }

    public function shortlisted()
    {
        $data = ShortlistedProperty::with('property', 'user')->latest()->paginate(10);
        return view('admin.realstate.activity.shortlisted', compact('data'));
    }

    // public function contacted()
    // {
    //     $data = PropertyLead::with('property')->latest()->paginate(10);
    //     return view('admin.realstate.activity.contacted', compact('data'));
    // }
}
