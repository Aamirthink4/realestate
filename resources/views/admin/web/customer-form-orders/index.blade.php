@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h4>Buy Now Orders</h4>
    </div>

    {{-- TABLE --}}
    <table class="table table-bordered" id="orders">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Pincode</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $order->product->name ?? '-' }}</td>

                    <td>
                        {{ $order->name }} <br>
                        <small class="text-muted">{{ $order->email }}</small>
                    </td>

                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->address }}</td>
                    <td>{{ $order->pincode }}</td>

                    <td>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    <td>{{ $order->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No orders found</td>
                </tr>
            @endforelse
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
