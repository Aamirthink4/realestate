<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::latest()->paginate(10);
        return view('admin.web.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.web.banners.create-edit');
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
        $data['order'] = $request->order ?? 0;
        $data['status'] = $request->has('status');

        // Background Image
        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->uploadImage($request->background_image, 'banners/bg');
        }

        // Image
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->image, 'banners');
        }

        Banner::create($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner)
    {
        return view('admin.web.banners.create-edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['order'] = $request->order ?? 0;
        $data['status'] = $request->has('status');

        // Background Image
        if ($request->hasFile('background_image')) {
            if ($banner->background_image && File::exists(public_path('storage/' . $banner->background_image))) {
                File::delete(public_path('storage/' . $banner->background_image));
            }
            $data['background_image'] = $this->uploadImage($request->background_image, 'banners/bg');
        }

        // Image
        if ($request->hasFile('image')) {
            if ($banner->image && File::exists(public_path('storage/' . $banner->image))) {
                File::delete(public_path('storage/' . $banner->image));
            }
            $data['image'] = $this->uploadImage($request->image, 'banners');
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        if ($banner->background_image && File::exists(public_path('storage/' . $banner->background_image))) {
            File::delete(public_path('storage/' . $banner->background_image));
        }

        if ($banner->image && File::exists(public_path('storage/' . $banner->image))) {
            File::delete(public_path('storage/' . $banner->image));
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner deleted successfully.');
    }

    private function uploadImage($file, $path)
    {
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($path, $name, 'public');

        return $path.'/'.$name;
    }
}
