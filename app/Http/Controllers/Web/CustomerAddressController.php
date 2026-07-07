<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;

class CustomerAddressController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal_code' => 'required',
        ]);

        $customerId = auth()->guard('customer')->id();

        // If new address is default → unset old default
        if ($request->new_is_default) {
            CustomerAddress::where('customer_id', $customerId)
                ->update(['is_default' => 0]);
        }

        $address = CustomerAddress::create([
            'customer_id' => $customerId,
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'is_default' => $request->new_is_default ? 1 : 0,
        ]);

        return response()->json([
            'success' => true,
            'address' => $address
        ]);
    }

    public function edit($id)
    {
        $address = CustomerAddress::where('id', $id)
            ->where('customer_id', auth()->guard('customer')->id())
            ->firstOrFail();

        return view('web.address-edit', compact('address'));
    }

    public function update(Request $request, $id)
    {
        $address = CustomerAddress::where('id', $id)
            ->where('customer_id', auth()->guard('customer')->id())
            ->firstOrFail();

        $address->update($request->only([
            'name',
            'phone',
            'address',
            'city',
            'state',
            'postal_code'
        ]));

        return redirect()
            ->route('web.checkout')
            ->with('success', 'Address updated successfully');
    }


    public function setDefault(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:customer_addresses,id',
        ]);

        $customerId = auth()->guard('customer')->id();

        // Remove old default
        CustomerAddress::where('customer_id', $customerId)
            ->update(['is_default' => 0]);

        // Set new default
        CustomerAddress::where('id', $request->address_id)
            ->where('customer_id', $customerId)
            ->update(['is_default' => 1]);

        return response()->json([
            'success' => true
        ]);
    }
    public function destroy(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:customer_addresses,id'
        ]);

        $customerId = auth()->guard('customer')->id();

        $address = CustomerAddress::where('id', $request->address_id)
            ->where('customer_id', $customerId)
            ->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Address not found'
            ], 404);
        }

        // If default → set another default
        if ($address->is_default) {
            $newDefault = CustomerAddress::where('customer_id', $customerId)
                ->where('id', '!=', $address->id)
                ->first();

            if ($newDefault) {
                $newDefault->update(['is_default' => 1]);
            }
        }

        $address->delete();

        return response()->json([
            'success' => true
        ]);
    }
}
