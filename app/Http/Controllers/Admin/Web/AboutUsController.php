<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;
use Illuminate\Support\Facades\File;

class AboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aboutUs = AboutUs::latest()->paginate(10);
        return view('admin.web.about-us.index', compact('aboutUs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.web.about-us.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->image, 'about-us');
        }

        AboutUs::create($data);

        return redirect()->route('admin.about-us.index')
            ->with('success', 'About Us created successfully.');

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
    public function edit(AboutUs $about_u)
    {
         return view('admin.web.about-us.create-edit', ['about' => $about_u]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AboutUs $about_u)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('image')) {
            if ($about_u->image && File::exists(public_path('storage/' . $about_u->image))) {
                File::delete(public_path('storage/' . $about_u->image));
            }
            $data['image'] = $this->uploadImage($request->image, 'about-us');
        }
        
 
        $about_u->update($data);

        return redirect()->route('admin.about-us.index')->with('success', 'About Us updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( AboutUs $about_u)
    {
        if ($about_u->image && File::exists(public_path('storage/' . $about_u->image))) {
            File::delete(public_path('storage/' . $about_u->image));
        }

        $about_u->delete();

        return redirect()->route('admin.about-us.index')
            ->with('success', 'About Us deleted successfully.');
    }

    private function uploadImage($file, $path)
    {
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($path, $name, 'public');
        return $path.'/'.$name;
    }


}
