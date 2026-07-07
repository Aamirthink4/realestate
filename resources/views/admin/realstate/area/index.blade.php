@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">
        <h4>Area List</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.areas.create') }}" class="btn btn-primary">
                Add Area
            </a>
            <input type="text" id="search" class="form-control" placeholder="Search area..." style="width: 220px;">
        </div>
        <div id="areaTable">
            <table class="table table-bordered" id="areas">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($areas as $area)
                        <tr>
                            <td>{{ $areas->firstItem() + $loop->index }}</td>

                            <td>{{ $area->city->state->state_name }}</td>
                            <td>{{ $area->city->city_name }}</td>
                            <td>
                                {{ $area->area_name }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $area->status == 1 ? 'success' : 'danger' }}">
                                    {{ $area->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.areas.edit', $area->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.areas.destroy', $area->id) }}" method="POST"
                                    class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this area?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>


            <div class="mt-3">
                {{ $areas->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {

            function fetchAreas(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.areas.index') }}",
                    data: {
                        search: query,
                        page: page
                    },
                    success: function(data) {
                        $('#areaTable').html(data);
                    }
                });
            }

            // Search
            $('#search').on('keyup', function() {
                let query = $(this).val();
                fetchAreas(query);
            });

            // Pagination click
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                let query = $('#search').val();
                fetchAreas(query, page);
            });

        });
    </script>
@endsection
