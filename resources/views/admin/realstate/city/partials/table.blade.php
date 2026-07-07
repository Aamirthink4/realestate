<table class="table table-bordered" id="cities">
    <thead>
        <tr>
            <th>#</th>
            <th>State</th>
            <th>City</th>
            <th>Status</th>
            <th width="180">Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($cities as $city)
            <tr>
                <td>{{ $cities->firstItem() + $loop->index }}</td>

                <td>{{ $city->state->state_name }}</td>
                <td>
                    {{ $city->city_name }}
                </td>

                <td>
                    <span class="badge bg-{{ $city->status == 1 ? 'success' : 'danger' }}">
                        {{ $city->status == 1 ? 'Active' : 'Inactive' }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('admin.cities.edit', $city->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('admin.cities.destroy', $city->id) }}" method="POST" class="d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this city?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>

</table>


<div class="mt-3">
    {{ $cities->links('pagination::bootstrap-4') }}
</div>
