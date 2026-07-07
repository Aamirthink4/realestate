@extends('admin.layouts.master')
@section('content')
    <div class="card p-4 shadow-sm">

        <h4>Property List</h4>

        <div class="d-flex justify-content-between mb-3">
            <input type="text" id="search" class="form-control" placeholder="Search Property..." style="width: 220px;">
        </div>

        <div id="PropertyLeadTable">
            <table class="table table-bordered table-hover" id="properties">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Property Title</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Dealer Name</th>
                        <th>Dealer Phone</th>
                        <th>Dealer Email</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($leads as $key => $lead)
                        <tr>
                            <td>{{ $leads->firstItem() + $key }}</td>
                            <td>{{ $lead->property->title ?? 'N/A' }}</td>
                            <td>{{ $lead->name }}</td>
                            <td>{{ $lead->phone }}</td>
                            <td>{{ $lead->email }}</td>
                            <td>{{ $lead->property->user->name ?? 'N/A' }}</td>
                            <td>{{ $lead->property->user->phone ?? 'N/A' }}</td>
                            <td>{{ $lead->property->user->email ?? 'N/A' }}</td>
                            <td>{{ $lead->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No Leads Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $leads->links('pagination::bootstrap-4') }}
            </div>
        </div>

    </div>

    <script>
        $(document).ready(function() {

            function fetchProperties(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.property-leads.index') }}",
                    data: {
                        search: query,
                        page: page
                    },
                    success: function(data) {
                        $('#PropertyLeadTable').html(data);
                    }
                });
            }

            $('#search').on('keyup', function() {
                let query = $(this).val();
                fetchProperties(query);
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                let query = $('#search').val();
                fetchProperties(query, page);
            });

        });
    </script>
@endsection
