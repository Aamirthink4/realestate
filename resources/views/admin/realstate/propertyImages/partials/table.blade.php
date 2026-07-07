<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Property</th>
            <th>Featured</th>
            <th>Status</th>
            <th width="160">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($images as $image)
            <tr>
                <td>{{ $images->firstItem() + $loop->index }}</td>

                <td>
                    <img src="{{ asset('storage/' . $image->image) }}" width="80" class="img-thumbnail">
                </td>

                <td>{{ $image->property->title ?? 'N/A' }}</td>

                <td>
                    {!! $image->is_featured
                        ? '<span class="badge bg-primary">Featured</span>'
                        : '<span class="badge bg-secondary">No</span>' !!}
                </td>

                <td>
                    {!! $image->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>' !!}
                </td>

                <td>
                    <a href="{{ route('admin.property-images.edit', $image->id) }}"
                        class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.property-images.destroy', $image->id) }}" method="POST"
                        class="d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No images found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $images->links('pagination::bootstrap-4') }}
</div>
