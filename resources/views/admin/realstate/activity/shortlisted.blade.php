@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">

        <h4>User Shortlisted Property</h4>

        {{-- <div class="d-flex justify-content-between mb-3">
            <input type="text" id="search" class="form-control" placeholder="Search Property..." style="width: 220px;">
        </div> --}}

        <div id="PropertyLeadTable">
            <table class="table table-bordered table-hover" id="properties">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Property</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->user->name ?? 'Guest' }}</td>
                            <td>{{ $item->property->title ?? '-' }}</td>
                            <td>{{ $item->created_at }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $data->links('pagination::bootstrap-4') }}
            </div>
        </div>

    </div>
@endsection
