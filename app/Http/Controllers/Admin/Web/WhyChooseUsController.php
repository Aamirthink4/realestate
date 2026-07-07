<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhyChooseUs;
use Illuminate\Support\Facades\File;

class WhyChooseUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = WhyChooseUs::latest()->paginate(10);
        return view('admin.web.why-choose-us.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.web.why-choose-us.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('icon')) {
            $data['icon'] = $this->uploadIcon($request->icon,'why-choose-us');
        }

        WhyChooseUs::create($data);

        return redirect()->route('admin.why-choose-us.index')->with('success', 'Why Choose Us item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WhyChooseUs $why_choose_u)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WhyChooseUs $why_choose_u)
    {
        return view('admin.web.why-choose-us.create-edit', ['item' => $why_choose_u]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WhyChooseUs $why_choose_u)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('icon')) {
            if ($why_choose_u->icon && File::exists(public_path('storage/' . $why_choose_u->icon))) {
                File::delete(public_path('storage/' . $why_choose_u->icon));
            }
            $data['icon'] = $this->uploadIcon($request->icon,'why-choose-us');
        }

        $why_choose_u->update($data);

        return redirect()->route('admin.why-choose-us.index')->with('success', 'Why Choose Us item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WhyChooseUs $why_choose_u)
    {
        if ($why_choose_u->icon && File::exists(public_path('storage/' . $why_choose_u->icon))) {
            File::delete(public_path('storage/' . $why_choose_u->icon));
        }

        $why_choose_u->delete();

        return redirect()->route('admin.why-choose-us.index')->with('success', 'Why Choose Us item deleted successfully.');
    }

    private function uploadIcon($file,$path)
    {
        $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($path, $name, 'public');

        return $path.'/'.$name;
    }
}
