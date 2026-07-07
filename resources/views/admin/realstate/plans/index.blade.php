@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h4>Plans List</h4>
        <a href="{{ route('admin.userplans.create') }}" class="btn btn-primary">
            Add Plan
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Property Limit</th>
                <th>Price</th>
                <th>Duration (Days)</th>
                <th>Type</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($plans as $key => $plan)
                <tr>
                    <td>{{ $key + 1 }}</td>

                    <td>{{ $plan->name }}</td>

                    <td>{{ $plan->property_limit }}</td>

                    <td>₹{{ number_format($plan->price, 2) }}</td>

                    <td>{{ $plan->duration_days ?? '-' }}</td>

                    <td>
                        @if($plan->is_free)
                            <span class="badge bg-success">Free</span>
                        @else
                            <span class="badge bg-warning">Paid</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.userplans.edit',$plan->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.userplans.destroy',$plan->id) }}"
                              method="POST"
                              class="d-inline-block">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this plan?')">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection