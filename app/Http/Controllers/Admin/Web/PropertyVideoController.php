<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyVideoController extends Controller
{
    public function index(Request $request)
    {
        $videos = PropertyVideo::with('property')
            ->when($request->search, function ($q) use ($request) {
                $q->where('video_url', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10);

        if ($request->ajax()) {
            return view('admin.realstate.propertyVideo.partials.table', compact('videos'))->render();
        }

        return view('admin.realstate.propertyVideo.index', compact('videos'));
    }

    public function create()
    {
        $properties = Property::where('status', 1)->get();
        return view('admin.realstate.propertyVideo.create-edit', compact('properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'type'        => 'required|in:youtube,vimeo,upload',
            'thumbnail'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['property_id', 'type']);

        // ✅ HANDLE MP4 UPLOAD
        if ($request->type === 'upload') {

            $request->validate([
                'video_file' => 'required|mimes:mp4|max:51200', // 50MB
            ]);

            $path = $request->file('video_file')
                ->store('property-videos', 'public');

            $data['video_url'] = $path;
        } else {
            // ✅ HANDLE YOUTUBE / VIMEO
            $request->validate([
                'video_url' => 'required|url',
            ]);

            $data['video_url'] = $request->video_url;
        }

        // ✅ THUMBNAIL
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')
                ->store('property-video-thumbnails', 'public');
        }

        PropertyVideo::create($data);

        return redirect()
            ->route('admin.property-videos.index')
            ->with('success', 'Property video added successfully');
    }


    public function edit(PropertyVideo $propertyVideo)
    {
        $properties = Property::where('status', 1)->get();
        return view('admin.realstate.propertyVideo.create-edit', compact('propertyVideo', 'properties'));
    }

    public function update(Request $request, PropertyVideo $propertyVideo)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'type'        => 'required|in:youtube,vimeo,upload',
            'video_url'   => 'required',
            'thumbnail'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['property_id', 'type', 'video_url']);

        if ($request->hasFile('thumbnail')) {
            if ($propertyVideo->thumbnail) {
                Storage::disk('public')->delete($propertyVideo->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')
                ->store('property-videos', 'public');
        }

        $propertyVideo->update($data);

        return redirect()->route('admin.property-videos.index')
            ->with('success', 'Property video updated successfully');
    }

    public function destroy(PropertyVideo $propertyVideo)
    {
        if ($propertyVideo->thumbnail) {
            Storage::disk('public')->delete($propertyVideo->thumbnail);
        }

        $propertyVideo->delete();

        return redirect()->route('admin.property-videos.index')
            ->with('success', 'Property video deleted successfully');
    }
}
