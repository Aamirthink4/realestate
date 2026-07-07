@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4>Property Videos</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.property-videos.create') }}" class="btn btn-primary">
                Add Video
            </a>
            <input type="text" id="search" class="form-control" placeholder="Search video..." style="width:220px;">
        </div>

        <div id="videoTable">
            @include('admin.realstate.propertyVideo.partials.table')
        </div>

    </div>

    <script>
        $(document).ready(function() {

            function fetchVideos(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.property-videos.index') }}",
                    data: {
                        search: query,
                        page: page
                    },
                    success: function(data) {
                        $('#videoTable').html(data);
                    }
                });
            }

            $('#search').keyup(function() {
                fetchVideos($(this).val());
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchVideos($('#search').val(), page);
            });

        });
    </script>
@endsection
