@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">

        <h4>State List</h4>
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.states.create') }}" class="btn btn-primary">
                Add State
            </a>
            <input type="text" id="search" class="form-control" placeholder="Search state..." style="width: 220px;">
        </div>

        <div id="stateTable">
            <table class="table table-bordered" id="states">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($states as $state)
                        <tr>
                            <td>{{ $states->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $state->state_name }}
                            </td>


                            <td>
                                <span class="badge bg-{{ $state->status == 1 ? 'success' : 'danger' }}">
                                    {{ $state->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.states.edit', $state->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.states.destroy', $state->id) }}" method="POST"
                                    class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this state?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>


            <div class="mt-3">
                {{ $states->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {

            function fetchStates(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.states.index') }}",
                    data: {
                        search: query,
                        page: page
                    },
                    success: function(data) {
                        $('#stateTable').html(data);
                    }
                });
            }

            // Search
            $('#search').on('keyup', function() {
                let query = $(this).val();
                fetchStates(query);
            });

            // Pagination click
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                let query = $('#search').val();
                fetchStates(query, page);
            });

        });
    </script>
@endsection
