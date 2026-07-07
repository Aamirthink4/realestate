@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between mb-3">
            <h4>Banner List</h4>
            <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">Add Banner</a>
        </div>

        <table class="table table-bordered" id="banners">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Sub Title</th>
                    <th>Background Image</th>
                    <th>Image</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($banners as $banner)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $banner->title }}</td>
                        <td>{{ $banner->sub_title }}</td>

                        <td>
                            @if ($banner->background_image)
                                <img src="{{ asset('storage/' . $banner->background_image) }}"
                                     width="80" class="img-thumbnail">
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            @if ($banner->image)
                                <img src="{{ asset('storage/' . $banner->image) }}"
                                     width="80" class="img-thumbnail">
                            @else
                                —
                            @endif
                        </td>

                        <td>{{ $banner->order }}</td>

                        <td>
                            <span class="badge bg-{{ $banner->status ? 'success' : 'danger' }}">
                                {{ $banner->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.banners.edit', $banner->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.banners.destroy', $banner->id) }}"
                                  method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this banner?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="mt-3">
            {{ $banners->links('pagination::bootstrap-4') }}
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#banners').DataTable({
                paging: false,       // Disable DataTables pagination
                info: false,
                ordering: true,
                searching: true,
                lengthChange: false,
                dom: '<"top"f>rt<"clear">'
            });
        });
    </script>
@endsection
