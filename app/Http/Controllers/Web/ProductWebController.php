<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialSetting;
use App\Models\Contact;
use App\Models\ProductService;
use App\Models\ProductComment;
use App\Models\ProductReview;
use App\Models\Product;
use App\Models\BuyNowOrder;
use App\Mail\CustomerFormOrderMail;
use Illuminate\Support\Facades\Mail;


class ProductWebController extends Controller
{

    public function index($slug)
    {
        $currentService = ProductService::where('slug', $slug)->firstOrFail();

          // STORE LAST VISITED SHOP / SERVICE PAGE
        session(['last_product_url' => url()->current()]);

        $data = [
          
            'productServices' => ProductService::where('status', 1)->get(),

            'service' => $currentService,

            'products' => Product::with('productfirstImage')
                ->where('product_service_id', $currentService->id)
                ->where('status', 1)
                ->get(),

            'socialSetting' => SocialSetting::first(),
            'contactInfo'   => Contact::first(),
        ];

        return view('web.product', $data);

    }

    public function show($slug)
    {
        $product = Product::with(['images', 'productService'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $data = [
            'product' => $product,

            'productServices' => ProductService::where('status', 1)->get(),

            // ✅ COMMENTS & REVIEWS
            'comments' => ProductComment::where('product_id', $product->id)
                ->latest()
                ->get(),

            'reviews' => ProductReview::where('product_id', $product->id)
                ->latest()
                ->get(),

            // optional if you already use these globally
            'socialSetting' => SocialSetting::first(),
            'contactInfo'   => Contact::first(),
        ];

        return view('web.product-details', $data);
    }
   public function buyNowStore(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string',
            'pincode'    => 'required|string|max:10',
        ]);

        try {

            // STORE ORDER
            $order = BuyNowOrder::create([
                'product_id' => $request->product_id,
                'name'       => $request->name,
                'email'      => $request->email,
                'phone'      => $request->phone,
                'address'    => $request->address,
                'pincode'    => $request->pincode,
                'status'     => 'pending',
            ]);

            //  SEND EMAIL TO ADMIN
            Mail::to('ravikantkr108108@gmail.com')
                ->send(new CustomerFormOrderMail($order));

            return redirect()->back()->with('success', 'Order submitted successfully!');

        } catch (\Exception $e) {

            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }



}
