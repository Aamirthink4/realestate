@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">

        <h4>Property List</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">
                Add Property
            </a>
            <input type="text" id="search" class="form-control" placeholder="Search Property..." style="width: 220px;">
        </div>

        <div id="propertyTable">
            <table class="table table-bordered table-hover" id="properties">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Purpose</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Area</th>
                        <th>Beds</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($properties as $property)
                        <tr>
                            <td>{{ $properties->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $property->title ? ucfirst($property->title) : '-' }}</strong><br>
                                <small class="text-muted">{{ $property->slug }}</small>
                            </td>

                            <td>{{ $property->property_purpose ? ucfirst($property->property_purpose) : '-' }}</td>

                            <td>{{ $property->property_type ? ucfirst($property->property_type) : '-' }}</td>

                            <td>
                                ₹{{ number_format($property->price) }} <br>
                                <small>{{ $property->price_type ? ucfirst($property->price_type) : '-' }}</small>
                            </td>

                            <td>
                                {{ $property->area_size ? ucfirst($property->area_size) : '-' }}
                                {{ $property->area_unit ? ucfirst($property->area_unit) : '-' }}
                            </td>

                            <td>{{ $property->bedrooms ? $property->bedrooms : '-' }}
                            </td>

                             <td>{{ ucfirst($property->city?->city_name ?? $property->seller_city ?? '-') }}</td>

                            <td>
                                @if ($property->property_status == 1)
                                    <span class="badge bg-success">Active</span>
                                @elseif ($property->property_status == 2)
                                    <span class="badge bg-warning">Sold</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-{{ $property->is_featured ? 'primary' : 'secondary' }}">
                                    {{ $property->is_featured ? 'Yes' : 'No' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.properties.edit', $property->id) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST"
                                    class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this property?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">No properties found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $properties->links('pagination::bootstrap-4') }}
            </div>
        </div>

    </div>


    <script>
        $(document).ready(function() {

            function fetchProperties(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.properties.index') }}",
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
