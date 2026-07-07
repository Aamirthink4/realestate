@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between mb-3">
        <h4>Why Choose Us</h4>
        <a href="{{ route('admin.why-choose-us.create') }}" class="btn btn-primary">
            Add Item
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Icon</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->title }}</td>
                    <td>
                        @if($item->icon)
                            <img src="{{ asset('storage/' . $item->icon) }}" width="60">
                        @else —
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-{{ $item->status ? 'success' : 'danger' }}">
                            {{ $item->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.why-choose-us.edit', $item->id) }}"
                           class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.why-choose-us.destroy', $item->id) }}"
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
        {{ $items->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection
