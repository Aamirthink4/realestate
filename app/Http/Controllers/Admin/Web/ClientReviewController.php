<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClientReview;
use Illuminate\Support\Facades\File;

class ClientReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews = ClientReview::latest()->paginate(10);
        return view('admin.web.client-reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.web.client-reviews.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->uploadImage($request->background_image,'client-reviews');
        }

        ClientReview::create($data);

        return redirect()->route('admin.client-reviews.index')->with('success', 'Client Review created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClientReview $client_review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClientReview $client_review)
    {
        return view('admin.web.client-reviews.create-edit', [
            'review' => $client_review
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientReview $client_review)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();
        $data['status'] = $request->has('status');

        if ($request->hasFile('background_image')) {
            if ($client_review->background_image && File::exists(public_path('storage/' . $client_review->background_image))) {
                File::delete(public_path('storage/' . $client_review->background_image));
            }
            $data['background_image'] = $this->uploadImage($request->background_image,'client-reviews');
        }

        $client_review->update($data);

        return redirect()->route('admin.client-reviews.index')->with('success', 'Client Review updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClientReview $client_review)
    {
         if ($client_review->background_image && File::exists(public_path('storage/' . $client_review->background_image))) {
            File::delete(public_path('storage/' . $client_review->background_image));
        }

        $client_review->delete();

        return redirect()->route('admin.client-reviews.index')->with('success', 'Client Review deleted successfully.');
    }

    
    private function uploadImage($file,$path)
    {
        $name = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $file->storeAs($path, $name, 'public');

        return $path.'/'.$name;
    }
}
