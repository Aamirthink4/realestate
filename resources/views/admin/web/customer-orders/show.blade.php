@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h4>Order Details</h4>
        <a href="{{ route('admin.customer-orders.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>

    <!-- ORDER + CUSTOMER -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h6>Order Info</h6>
            <p><b>Order No:</b> {{ $customerOrder->order_number }}</p>
            <p>
                <b>Status:</b>
                <span class="badge bg-{{ $customerOrder->status == 'completed' ? 'success' : 'warning' }}">
                    {{ ucfirst($customerOrder->status) }}
                </span>
            </p>
            <p><b>Date:</b> {{ $customerOrder->created_at->format('d M Y') }}</p>
        </div>

        <div class="col-md-6">
            <h6>Customer Info</h6>
            <p><b>Name:</b> {{ $customerOrder->customer->name }}</p>
            <p><b>Email:</b> {{ $customerOrder->customer->email }}</p>
            <p><b>Phone:</b> {{ $customerOrder->address->phone ?? '-' }}</p>
        </div>
    </div>

    <!-- ADDRESS -->
    <div class="mb-4">
        <h6>Delivery Address</h6>
        <div class="border p-3 rounded bg-light">
            {{ $customerOrder->address->address ?? '-' }} <br>
            {{ $customerOrder->address->city ?? '' }},
            {{ $customerOrder->address->state ?? '' }},
            {{ $customerOrder->address->postal_code ?? '' }}<br>
            {{ $customerOrder->address->phone ?? '' }}
        </div>
    </div>

    <!-- ITEMS -->
    <h6>Ordered Products</h6>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($customerOrder->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>₹{{ number_format($item->price,2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->total,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TOTAL -->
    <div class="row justify-content-end">
        <div class="col-md-4">
            <table class="table">
                <tr>
                    <th>Subtotal</th>
                    <td class="text-end">₹{{ number_format($customerOrder->subtotal,2) }}</td>
                </tr>
                <tr>
                    <th>Grand Total</th>
                    <td class="text-end fw-bold">
                        ₹{{ number_format($customerOrder->total,2) }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

</div>
@endsection
