<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\CustomerOrder;
use App\Models\CustomerOrderItem;
use App\Models\CustomerAddress;

class CheckoutWebController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('web.cart');
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

        $addresses = auth()->guard('customer')->check()
            ? auth()->guard('customer')->user()->addresses()->get()
            : collect();

        $defaultAddress = $addresses->where('is_default', 1)->first();



        return view('web.checkout', compact('cart', 'subtotal', 'addresses', 'defaultAddress'));
    }

    public function placeOrder(Request $request)
    {
        if (!auth()->guard('customer')->check()) {
            return redirect()->route('customer.login');
        }

        $request->validate([
            'address_id' => 'required|exists:customer_addresses,id',
        ]);

        $cart = session('cart');
        if (!$cart || count($cart) === 0) {
            return redirect()->route('web.cart');
        }

        DB::transaction(function () use ($request, $cart) {

            $customerId = auth()->guard('customer')->id();

            // Get default address
            $address = CustomerAddress::where('customer_id', $customerId)
                ->where('is_default', 1)
                ->first();

            if (!$address) {
                return redirect()->route('web.checkout')
                    ->with('error', 'Please select or add a default address');
            }

            $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

            $order = CustomerOrder::create([
                'customer_id' => auth()->guard('customer')->id(),
                'customer_address_id' => $address->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                CustomerOrderItem::create([
                    'customer_order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'total' => $item['price'] * $item['qty'],
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Order placed successfully!');
    }

    public function authCheck(Request $request)
    {
        session()->put('checkout_data', $request->all());

        $customer = Customer::where('email', $request->email)->first();

        if ($customer) {
            return redirect()->route('customer.login');
        }

        return redirect()->route('customer.register');
    }

    public function selectAddress(Request $request)
    {
        session(['checkout_address_id' => $request->address_id]);

        return response()->json([
            'success' => true
        ]);
    }
}

// namespace App\Http\Controllers\Web;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB; 
// use Illuminate\Support\Str;

// use App\Models\CustomerOrder;
// use App\Models\CustomerOrderItem;
// use App\Models\CustomerAddress;

// class CheckoutWebController extends Controller
// {
//     public function index()
//     {
//         $cart = session()->get('cart', []);
//         if (empty($cart)) {
//             return redirect()->route('web.cart');
//         }

//         $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['qty']);

//         $addresses = [];
//         if (auth()->guard('customer')->check()) {
//             $addresses = auth()->guard('customer')->user()
//                 ->addresses()
//                 ->orderByDesc('is_default')
//                 ->get();
//         }

//         return view('web.checkout', compact('cart', 'subtotal', 'addresses'));
//     }

//     public function placeOrder(Request $request)
//     {
//         //  Must be logged in
//         if (!auth()->guard('customer')->check()) {
//             session()->put('checkout_data', $request->all());
//             return redirect()->route('customer.login');
//         }

//         $cart = session('cart');

//         if (!$cart || count($cart) === 0) {
//             return redirect()->route('web.cart');
//         }

//         //  Validate address fields
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'phone' => 'required|string|max:20',
//             'address' => 'required|string',
//             'city' => 'required|string',
//             'state' => 'required|string',
//             'postal_code' => 'required|string',
//         ]);

//         DB::transaction(function () use ($request, $cart) {

//             //  Save address
//             $address = CustomerAddress::create([
//                 'customer_id' => auth()->guard('customer')->id(),
//                 'name' => $request->name,
//                 'phone' => $request->phone,
//                 'address' => $request->address,
//                 'city' => $request->city,
//                 'state' => $request->state,
//                 'postal_code' => $request->postal_code,
//                 'is_default' => true,
//             ]);

//             $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['qty']);

//             //  Create order
//             $order = CustomerOrder::create([
//                 'customer_id' => auth()->guard('customer')->id(),
//                 'customer_address_id' => $address->id,
//                 'order_number' => 'ORD-' . strtoupper(Str::random(8)),
//                 'subtotal' => $subtotal,
//                 'total' => $subtotal,
//                 'status' => 'pending',
//             ]);

//             //  Create order items
//             foreach ($cart as $item) {
//                 CustomerOrderItem::create([
//                     'customer_order_id' => $order->id,
//                     'product_id' => $item['id'],
//                     'product_name' => $item['name'],
//                     'price' => $item['price'],
//                     'quantity' => $item['qty'],
//                     'total' => $item['price'] * $item['qty'],
//                 ]);
//             }
//         });

//         //  Clear cart
//         session()->forget('cart');
//         session()->forget('checkout_data');

//         return redirect()->route('home')->with('success', 'Order placed successfully!');
//     }



//     public function authCheck(Request $request)
//     {
//         session()->put('checkout_data', $request->all());

//         $customer = Customer::where('email', $request->email)->first();

//         if ($customer) {
//             return redirect()->route('customer.login');
//         }

//         return redirect()->route('customer.register');
//     }
// }
