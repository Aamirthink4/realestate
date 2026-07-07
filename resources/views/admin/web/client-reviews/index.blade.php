@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between mb-3">
        <h4>Client Reviews</h4>
        <a href="{{ route('admin.client-reviews.create') }}" class="btn btn-primary">
            Add Review
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Background</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($reviews as $review)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $review->title }}</td>

                    <td>
                        @if($review->background_image)
                            <img src="{{ asset('storage/' . $review->background_image) }}"
                                 width="80" class="img-thumbnail">
                        @else —
                        @endif
                    </td>

                    <td>
                        <span class="badge bg-{{ $review->status ? 'success' : 'danger' }}">
                            {{ $review->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('admin.client-reviews.edit', $review->id) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form method="POST"
                              action="{{ route('admin.client-reviews.destroy', $review->id) }}"
                              class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this review?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $reviews->links('pagination::bootstrap-4') }}
</div>
@endsection
