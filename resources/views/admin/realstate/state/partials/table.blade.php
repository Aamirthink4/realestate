<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Status</th>
            <th width="180">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($states as $state)
            <tr>
                <td>{{ $states->firstItem() + $loop->index }}</td>
                <td>{{ $state->state_name }}</td>
                <td>
                    <span class="badge bg-{{ $state->status ? 'success' : 'danger' }}">
                        {{ $state->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.states.edit', $state->id) }}"
                        class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.states.destroy', $state->id) }}" method="POST"
                        class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this state?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">No records found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $states->links('pagination::bootstrap-4') }}
</div>
