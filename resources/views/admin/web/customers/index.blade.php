@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between mb-3">
        <h4>Customer List</h4>
    </div>

    <table class="table table-bordered" id="customers">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($customers as $customer)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $customer->name }}</td>

                    <td>{{ $customer->email }}</td>

                    <td>
                        <span class="badge bg-success">
                            Active
                        </span>
                    </td>

                    <td>

                        <a href="{{ route('admin.customers.edit', $customer->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                              method="POST"
                              class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this customer?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-3">
        {{ $customers->links('pagination::bootstrap-4') }}
    </div>
</div>

<script>
$(document).ready(function () {
    $('#customers').DataTable({
        paging: false,
        info: false,
        ordering: true,
        searching: true,
        lengthChange: false,
        dom: '<"top"f>rt<"clear">'
    });
});
</script>
@endsection
