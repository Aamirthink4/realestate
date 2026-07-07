<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CountryController extends Controller
{
   
    public function index()
    {
        $countries = Country::latest()->paginate(10);
        return view('admin.realstate.country.index',compact('countries'));
    }

    public function create()
    {
        return view('admin.realstate.country.create-edit');
    }

    public function store(Request $request)
    {
         $request->validate([
            'country_name' => 'required|string|max:255',
        ]);

        $country = Country::create([
            'country_name' => $request->country_name,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.country.index')->with('success', 'Country created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $country = Country::find($id);
        return view('admin.realstate.country.create-edit', compact('country'));
    }

    public function update(Request $request, string $id)
    {
    $country = Country::findOrFail($id);

    $request->validate([
        'country_name' => 'required|string|max:100',
        'status'       => 'required|in:0,1',
    ]);

    $country->update([
        'country_name' => $request->country_name,
        'status'       => $request->status,
    ]);

    return redirect()->route('admin.country.index')
                     ->with('success', 'Country updated successfully.');
 }


    public function destroy(string $id)
    {
        $country = Country::findOrFail($id);

        $country->delete();

        return redirect()->route('admin.country.index')
                        ->with('success', 'Country deleted successfully.');
    }
}
