<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class SellerPropertyController extends Controller
{
    public function index()
    {
       
        $properties = Property::where('created_by_type', 'seller')
            ->latest()
            ->paginate(10);

        return view('admin.realstate.seller.index', compact('properties'));
    }

    public function changeStatus(Request $request, Property $property)
    {
        $request->validate([
            'status' => 'required|in:0,1,2',
        ]);

        $property->status = $request->status;
        $property->save();

        return back()->with('success', 'Property status updated successfully');
    }
}
