<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $services = ProductService::latest()->paginate(10);
            return view('admin.web.product-services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.web.product-services.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'image_one'   => 'nullable|image',
            'image_two'   => 'nullable|image',
            'image_three' => 'nullable|image',
        ]);

        $data = $request->only('title','home_description','description');
        $data['slug'] = Str::slug($request->title);
        $data['status'] = $request->has('status');

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $this->uploadImage(
                $request->file('banner_image'),
                'product-services/banners'
            );
        }

        foreach (['image_one','image_two','image_three'] as $img) {
            if ($request->hasFile($img)) {
                $data[$img] = $this->uploadImage($request->$img, 'product-services');
            }
        }

        ProductService::create($data);

        return redirect()->route('admin.product-services.index')->with('success','Product Service created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductService $product_service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductService $product_service)
    {
        return view('admin.web.product-services.create-edit', [
            'service' => $product_service
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductService $product_service)
    {
        $data = $request->only('title','home_description','description');
        $data['status'] = $request->has('status');

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $this->uploadImage(
                $request->file('banner_image'),
                'product-services/banners'
            );
        }

        foreach (['image_one','image_two','image_three'] as $img) {
            if ($request->hasFile($img)) {
                if ($product_service->$img && File::exists(public_path('storage/' . $product_service->$img))) {
                    File::delete(public_path('storage/' . $product_service->$img));
                }
                $data[$img] = $this->uploadImage($request->$img,'product-services');
            }
        }

        $product_service->update($data);

        return redirect()->route('admin.product-services.index')->with('success','Product Service updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductService $product_service)
    {
         foreach (['image_one','image_two','image_three'] as $img) {
            if ($product_service->$img && File::exists(public_path('storage/' . $product_service->$img))) {
                File::delete(public_path('storage/' . $product_service->$img));
            }
        }

        $product_service->delete();

        return back()->with('success','Deleted successfully');
    }

    private function uploadImage($file,$path)
    {
        $name = time().'_'.uniqid().'.'.$file->extension();
        $file->storeAs($path, $name, 'public');

        return $path.'/'.$name;
    }
}
