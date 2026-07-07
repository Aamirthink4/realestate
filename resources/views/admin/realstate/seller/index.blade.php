@extends('admin.layouts.master')

@section('title', 'Seller Properties')

@section('content')
<div class="container-fluid">

    <h4 class="mb-4">Seller Properties</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
            Add Property
        </a>
        <input type="text" id="search" class="form-control" placeholder="Search Property..." style="width: 220px;">
    </div>

    <div id="propertyTable">
        <div class="card">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Seller</th>
                            <th>Purpose</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Area</th>
                            <th>Beds</th>
                            <th>City</th>
                            <!-- <th>Featured</th> -->
                            <th>Status</th>
                            <th width="180">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($properties as $key => $property)
                            <tr>
                                <td>{{ $properties->firstItem() + $key }}</td>

                                <td><strong>{{ $property->title ? ucfirst($property->title) : '-' }}</strong><br>
                                <small class="text-muted">{{ $property->slug }}</small></td>
                                

                                <td>User ID: {{ $property->user_id }}</td>

                                <td>{{ $property->property_purpose ?? '-' }}</td>
                                <td>{{ $property->property_type ?? '-' }}</td>

                                <td>₹{{ number_format($property->price) }}</td>

                                <td>
                                    {{ $property->area_size ?? '-' }}
                                    {{ $property->area_unit ?? '-' }}
                                </td>

                                <td>{{ $property->bedrooms ?? '-' }}</td>

                                <td>{{ $property->seller_city ?? ($property->city->city_name ?? '-') }}</td>

                                <!-- <td>
                                    <span class="badge bg-{{ $property->is_featured ? 'primary' : 'secondary' }}">
                                        {{ $property->is_featured ? 'Yes' : 'No' }}
                                    </span>
                                </td> -->

                                <td>
                                    @if($property->status == 0)
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($property->status == 1)
                                        <span class="badge bg-success">Live</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.seller.properties.status', $property->id) }}" method="POST">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm mb-1">
                                            <option value="0" @selected($property->status == 0)>Pending</option>
                                            <option value="1" @selected($property->status == 1)>Approve</option>
                                            <option value="2" @selected($property->status == 2)>Reject</option>
                                        </select>

                                        <button class="btn btn-sm btn-primary w-100">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">
                                    No seller properties found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3 d-flex justify-content-center">
            {{ $properties->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<script>
$(document).ready(function() {

    function fetchProperties(query = '', page = 1) {
        $.ajax({
            url: "{{ route('admin.seller.properties') }}",
            data: {
                search: query,
                page: page
            },
            success: function(data) {
                $('#propertyTable').html(data);
            }
        });
    }

    // Search
    $('#search').on('keyup', function() {
        let query = $(this).val();
        fetchProperties(query);
    });

    // Pagination click
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        let query = $('#search').val();
        fetchProperties(query, page);
    });

});
</script>

@endsection
