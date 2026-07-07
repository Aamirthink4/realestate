@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between mb-3">
        <h4>Product Services</h4>
        <a href="{{ route('admin.product-services.create') }}" class="btn btn-primary">
            Add Service
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Image 1</th>
                <th>Image 2</th>
                <th>Image 3</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($services as $service)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $service->title }}</td>
                <td>
                    @if($service->image_one)
                        <img src="{{ asset('storage/' . $service->image_one) }}" width="80" class="img-thumbnail">
                    @else
                      —
                    @endif
                </td>
                <td>
                    @if($service->image_two)
                        <img src="{{ asset('storage/' . $service->image_two) }}" width="80" class="img-thumbnail">
                    @else
                      —
                    @endif
                </td>
                <td>
                    @if($service->image_three)
                        <img src="{{ asset('storage/' . $service->image_three) }}" width="80" class="img-thumbnail">
                    @else
                      —
                    @endif
                </td>
                <td>
                    <span class="badge bg-{{ $service->status ? 'success':'danger' }}">
                        {{ $service->status ? 'Active':'Inactive' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.product-services.edit',$service->id) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST"
                          action="{{ route('admin.product-services.destroy',$service->id) }}"
                          class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $services->links('pagination::bootstrap-4') }}
</div>
@endsection
