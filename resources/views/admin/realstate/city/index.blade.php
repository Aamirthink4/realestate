@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">
        <h4>City List</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.cities.create') }}" class="btn btn-primary">
                Add City
            </a>
            <input type="text" id="search" class="form-control" placeholder="Search city..." style="width: 220px;">
        </div>
        <div id="cityTable">
            <table class="table table-bordered" id="cities">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($cities as $city)
                        <tr>
                            <td>{{ $cities->firstItem() + $loop->index }}</td>

                            <td>{{ $city->state->state_name }}</td>
                            <td>
                                {{ $city->city_name }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $city->status == 1 ? 'success' : 'danger' }}">
                                    {{ $city->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.cities.edit', $city->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.cities.destroy', $city->id) }}" method="POST"
                                    class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this city?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>


            <div class="mt-3">
                {{ $cities->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {

            function fetchCities(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.cities.index') }}",
                    data: {
                        search: query,
                        page: page
                    },
                    success: function(data) {
                        $('#cityTable').html(data);
                    }
                });
            }

            // Search
            $('#search').on('keyup', function() {
                let query = $(this).val();
                fetchCities(query);
            });

            // Pagination click
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                let query = $('#search').val();
                fetchCities(query, page);
            });

        });
    </script>
@endsection
