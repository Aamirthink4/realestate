<table class="table table-bordered table-hover" id="amenities">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>name</th>
            <th>Status</th>
            <th width="160">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($amenities as $amenity)
            <tr>
                <td>{{ $amenities->firstItem() + $loop->index }}</td>

                <td>
                    <strong>{{ $amenity->name ? ucfirst($amenity->name) : '-' }}</strong><br>
                </td>


                {{-- <td>{{ $property->property_purpose ? ucfirst($property->property_purpose) : '-' }}</td> --}}



                <td>
                    @if ($amenity->status == 1)
                        <span class="badge bg-success">Active</span>
                    @elseif ($amenity->status == 2)
                        <span class="badge bg-warning">Sold</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.amenities.edit', $amenity->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('admin.amenities.destroy', $amenity->id) }}" method="POST"
                        class="d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this amenity?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="11" class="text-center">No amenities found</td>
            </tr>
        @endforelse
    </tbody>
</table>
<div class="mt-3">
    {{ $amenities->links('pagination::bootstrap-4') }}
</div>
