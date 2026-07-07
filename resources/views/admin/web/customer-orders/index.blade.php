@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h4>Customer Orders</h4>
    </div>
        <form method="GET" class="row g-3 mb-4">

            <!-- Order ID -->
            <div class="col-md-3">
                <input type="text"
                    name="order_number"
                    class="form-control"
                    placeholder="Order Number"
                    value="{{ request('order_number') }}">
            </div>

            <!-- From Date -->
            <div class="col-md-2">
                <input type="date"
                    name="from_date"
                    class="form-control"
                    value="{{ request('from_date') }}">
            </div>

            <!-- To Date -->
            <div class="col-md-2">
                <input type="date"
                    name="to_date"
                    class="form-control"
                    value="{{ request('to_date') }}">
            </div>

            <!-- Buttons -->
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('admin.customer-orders.index') }}"
                class="btn btn-secondary w-100">
                    Reset
                </a>
            </div>

        </form>
    <table class="table table-bordered" id="orders">
        <thead>
            <tr>
                <th>#</th>
                <th>Order No</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th width="120">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $order->order_number }}</td>

                    <td>
                        {{ $order->customer->name ?? '-' }} <br>
                        <small class="text-muted">{{ $order->customer->email ?? '' }}</small>
                    </td>

                    <td>₹{{ number_format($order->total,2) }}</td>

                    <td>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    <td>{{ $order->created_at->format('d M Y') }}</td>

                    <td>
                        <a href="{{ route('admin.customer-orders.show', $order) }}"
                           class="btn btn-sm btn-info">
                            View
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $orders->links('pagination::bootstrap-4') }}
    </div>

</div>

<script>
$(document).ready(function () {
    $('#orders').DataTable({
        paging: false,
        info: false,
        searching: true,
        ordering: true,
        lengthChange: false,
        dom: '<"top"f>rt<"clear">'
    });
});
</script>
@endsection
