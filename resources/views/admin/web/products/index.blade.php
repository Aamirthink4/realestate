@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h4>Product List</h4>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            Add Product
        </a>
    </div>

    <table class="table table-bordered" id="products">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Image</th>
                <th>Product Service</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Qty</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $product->name }}
                        
                    </td>
                    
                    <td>
                        @if($product->images->count())
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($product->images as $image)
                                    <img src="{{ asset('storage/' . $image->image) }}" class="img-thumbnail" width="60" height="60" style="object-fit: cover;">
                                @endforeach
                            </div>
                        @else
                            —
                        @endif
                    </td>


                    <td>{{ $product->productService->title ?? '-' }}</td>

                    <td>₹{{ number_format($product->price,2) }}</td>

                    <td>{{ $product->discount,2 }}</td>

                    <td>{{ $product->quantity }}</td>

                    <td>
                        <span class="badge bg-{{ $product->status ? 'success' : 'danger' }}">
                            {{ $product->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('admin.products.edit',$product->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.products.destroy',$product->id) }}"
                              method="POST" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this product?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $products->links('pagination::bootstrap-4') }}
    </div>
</div>

<script>
$(document).ready(function () {
    $('#products').DataTable({
        paging: false,
        info: false,
        ordering: true,
        searching: true,
        lengthChange: false,
        dom: '<"top"f>rt<"clear">'
    });
});
</script>
@endsection
