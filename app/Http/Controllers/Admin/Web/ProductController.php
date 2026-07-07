<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductService;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('images')->latest()->paginate(10);
        return view('admin.web.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {      
        $services = ProductService::where('status', 1)->get();
        return view('admin.web.products.create-edit', compact('services'));
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'image_one'   => 'nullable|image',
            'image_two'   => 'nullable|image',
            'image_three' => 'nullable|image',
            'image_four'  => 'nullable|image',
        ]);

        /* PRODUCT CREATE */
        $product = Product::create([
            'product_service_id' => $request->product_service_id,
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'short_description' => $request->short_description,
            'description' => $request->description,
            'type'        => $request->type,
            'price'       => $request->price,
            'discount'    => $request->discount ?? 0,
            'quantity'    => $request->quantity ?? 0,
            'status'      => $request->has('status'),
        ]);

        /* PRODUCT IMAGES */
        $this->storeImages($request, $product,'products');

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $product->load('images');
        $services = ProductService::where('status', 1)->get();
        return view('admin.web.products.create-edit', compact('product', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $product->update([
            'product_service_id' => $request->product_service_id,
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'short_description' => $request->short_description,
            'description' => $request->description,
            'price'       => $request->price,
            'discount'    => $request->discount ?? 0,
            'quantity'    => $request->quantity ?? 0,
            'status'      => $request->has('status'),
        ]);

        $fields = [
            'image_one'   => 0,
            'image_two'   => 1,
            'image_three' => 2,
            'image_four'  => 3,
        ];

        $images = $product->images()->get()->values(); // reset index

        foreach ($fields as $field => $index) {
            if ($request->hasFile($field)) {

                // delete old image (only this index)
                if (isset($images[$index])) {
                    $oldPath = public_path('storage/' . $images[$index]->image);
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                    $images[$index]->delete();
                }

                // upload new image
                $file = $request->file($field);
                $name = time().'_'.uniqid().'.'.$file->extension();
               $file->storeAs('products', $name, 'public');

                // insert at same position
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => 'products/'.$name,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            File::delete(public_path($img->image));
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    private function storeImages(Request $request, Product $product)
    {
        $images = ['image_one', 'image_two', 'image_three', 'image_four'];

        foreach ($images as $key) {
            if ($request->hasFile($key)) {
                $file = $request->$key;
                $name = time().'_'.uniqid().'.'.$file->extension();
                // $file->move(public_path('storage/'), $name);
                $file->storeAs('products', $name, 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => 'products/' .$name
                ]);
            }
        }
    }
}
