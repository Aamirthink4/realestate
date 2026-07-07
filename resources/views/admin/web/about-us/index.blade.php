@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between mb-3">
            <h4>About Us List</h4>
            <a href="{{ route('admin.about-us.create') }}" class="btn btn-primary">
                Add About Us
            </a>
        </div>

        <table class="table table-bordered" id="aboutUs">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th width="180">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($aboutUs as $about)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $about->title }}</td>

                        <td>
                            @if ($about->image)
                                <img src="{{ asset('storage/' . $about->image)  }}"
                                     width="80" class="img-thumbnail">
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            <span class="badge bg-{{ $about->status ? 'success' : 'danger' }}">
                                {{ $about->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.about-us.edit', $about->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('admin.about-us.destroy', $about->id) }}"
                                  method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this record?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="mt-3">
            {{ $aboutUs->links('pagination::bootstrap-4') }}
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#aboutUs').DataTable({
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
