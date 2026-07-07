@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">

        <div class="d-flex justify-content-between mb-3">
            <h4>Country List</h4>
            <a href="{{ route('admin.country.create') }}" class="btn btn-primary">
                Add Country
            </a>
        </div>

        <table class="table table-bordered" id="products">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($countries as $country)
                    <tr>
                        <td>{{ $countries->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $country->country_name }}
                        </td>


                        <td>
                            <span class="badge bg-{{ $country->status == 1 ? 'success' : 'danger' }}">
                                {{ $country->status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.country.edit', $country->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.country.destroy', $country->id) }}" method="POST"
                                class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>


        <div class="mt-3">
            {{ $countries->links('pagination::bootstrap-4') }}
        </div>
    </div>


    <!-- <script>
        $(document).ready(function() {
            $('#products').DataTable({
                paging: false,
                info: false,
                ordering: true,
                searching: true,
                lengthChange: false,
                dom: '<"top"f>rt<"clear">'
            });
        });
    </script> -->
@endsection
