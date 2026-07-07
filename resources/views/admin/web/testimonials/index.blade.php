@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between mb-3">
        <h4>Testimonials</h4>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
            Add Testimonial
        </a>
    </div>

    <table class="table table-bordered" id="testimonialTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Image</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($testimonials as $testimonial)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $testimonial->name }}</td>
                    <td>{{ $testimonial->designation }}</td>
                    <td>
                        @if($testimonial->image)
                            <img src="{{ asset('storage/' . $testimonial->image) }}" width="80" class="img-thumbnail">
                        @else —
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $testimonial->status ? 'success' : 'danger' }}">
                            {{ $testimonial->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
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
        {{ $testimonials->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
