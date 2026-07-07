<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartWebController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('web.cart', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);
        $cart = session()->get('cart', []);

        $qty = $request->qty ?? 1;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
                'image' => $product->images->first()->image ?? '',
                'qty'   => $qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('web.cart')->with('success', 'Product added to cart');
    }

    public function ajaxAdd(Request $request)
    {
        $product = Product::with('images')->findOrFail($request->id);
        $cart = session()->get('cart', []);

        $qty = (int) $request->qty;

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
                'image' => $product->images->first()->image ?? '',
                'qty'   => $qty,
            ];
        }

        session()->put('cart', $cart);

        // Cart count
        $cartCount = 0;
        foreach ($cart as $item) {
            $cartCount += $item['qty'];
        }

        return response()->json([
            'success'   => true,
            'cartCount' => $cartCount
        ]);
    }


    public function update(Request $request)
    {
        $cart = session()->get('cart', []);

        foreach ($request->qty as $id => $qty) {
            if (isset($cart[$id])) {
                $cart[$id]['qty'] = $qty;
            }
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Cart updated');
    }
    public function ajaxUpdate(Request $request)
    {
        $cart = session()->get('cart', []);

        $id  = $request->id;
        $qty = (int) $request->qty;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
            session()->put('cart', $cart);
        }

        // Item total
        $itemTotal = $cart[$id]['price'] * $cart[$id]['qty'];

        // Recalculate cart totals
        $subtotal = 0;
        $cartCount = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
            $cartCount += $item['qty'];
        }

        return response()->json([
            'itemTotal' => number_format($itemTotal, 2),
            'subtotal'  => number_format($subtotal, 2),
            'cartCount' => $cartCount,
        ]);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);

        session()->put('cart', $cart);
        return back()->with('success', 'Item removed');
    }
    public function ajaxRemove(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        $subtotal = 0;
        $cartCount = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
            $cartCount += $item['qty'];
        }

        return response()->json([
            'subtotal'  => number_format($subtotal, 2),
            'cartCount' => $cartCount
        ]);
    }
}
