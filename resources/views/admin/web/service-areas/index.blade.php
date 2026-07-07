@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between mb-3">
        <h4>Service Areas</h4>
        <a href="{{ route('admin.service-areas.create') }}" class="btn btn-primary">
            Add Service Area
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Background</th>
                <th>Image</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($serviceAreas as $area)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $area->title }}</td>

                    <td>
                        @if($area->background_image)
                            <img src="{{ asset('storage/' . $area->background_image) }}" width="80">
                        @else —
                        @endif
                    </td>

                    <td>
                        @if($area->image)
                            <img src="{{ asset('storage/' . $area->image) }}" width="80">
                        @else —
                        @endif
                    </td>

                    <td>
                        <span class="badge bg-{{ $area->status ? 'success' : 'danger' }}">
                            {{ $area->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('admin.service-areas.edit', $area->id) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.service-areas.destroy', $area->id) }}"
                              method="POST" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this item?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $serviceAreas->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
