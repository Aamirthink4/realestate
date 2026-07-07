<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceArea;
use Illuminate\Support\Facades\File;


class ServiceAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $serviceAreas = ServiceArea::latest()->paginate(10);
        return view('admin.web.service-areas.index', compact('serviceAreas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.web.service-areas.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->uploadImage($request->background_image, 'service-areas/bg');
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->image, 'service-areas');
        }

        ServiceArea::create($data);

        return redirect()->route('admin.service-areas.index')->with('success', 'Service Area created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceArea $service_area)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceArea $service_area)
    {
        return view('admin.web.service-areas.create-edit', [
            'serviceArea' => $service_area
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceArea $service_area)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('background_image')) {
            if ($service_area->background_image && File::exists(public_path('storage/' . $service_area->background_image))) {
                File::delete(public_path('storage/' . $service_area->background_image));
            }
            $data['background_image'] = $this->uploadImage($request->background_image, 'service-areas/bg');
        }

        if ($request->hasFile('image')) {
            if ($service_area->image && File::exists('storage/' . public_path($service_area->image))) {
                File::delete(public_path('storage/' . $service_area->image));
            }
            $data['image'] = $this->uploadImage($request->image, 'service-areas');
        }

        $service_area->update($data);

        return redirect()->route('admin.service-areas.index')->with('success', 'Service Area updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceArea $service_area)
    {
        if ($service_area->background_image && File::exists(public_path('storage/' . $service_area->background_image))) {
            File::delete(public_path('storage/' .$service_area->background_image));
        }

        if ($service_area->image && File::exists(public_path('storage/' . $service_area->image))) {
            File::delete(public_path('storage/' .$service_area->image));
        }

        $service_area->delete();

        return redirect()->route('admin.service-areas.index')->with('success', 'Service Area deleted successfully.');
    }

    private function uploadImage($file, $path)
    {
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($path, $name, 'public');

        return $path.'/'.$name;
    }
}
