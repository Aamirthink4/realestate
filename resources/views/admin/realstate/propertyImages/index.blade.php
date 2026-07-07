@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4>Property Images</h4>

        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('admin.property-images.create') }}" class="btn btn-primary">
                Add Property Image
            </a>

            <input type="text" id="search" class="form-control" placeholder="Search by Property..." style="width: 220px;">
        </div>

        <div id="propertyImageTable">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Property</th>
                        <th>Featured</th>
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($images as $image)
                        <tr>
                            <td>{{ $images->firstItem() + $loop->index }}</td>

                            <td>
                                <img src="{{ asset('storage/' . $image->image) }}" width="80" class="img-thumbnail">
                            </td>

                            <td>
                                {{ $image->property->title ?? 'N/A' }}
                            </td>

                            <td>
                                @if ($image->is_featured)
                                    <span class="badge bg-primary">Featured</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>

                            <td>
                                @if ($image->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.property-images.edit', $image->id) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.property-images.destroy', $image->id) }}" method="POST"
                                    class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No images found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $images->links('pagination::bootstrap-4') }}
            </div>
        </div>

    </div>

    {{-- AJAX --}}
    <script>
        $(document).ready(function() {

            function fetchImages(query = '', page = 1) {
                $.ajax({
                    url: "{{ route('admin.property-images.index') }}",
                    data: {
                        search: query,
                        page: page
                    },
                    success: function(data) {
                        $('#propertyImageTable').html(data);
                    }
                });
            }

            $('#search').on('keyup', function() {
                fetchImages($(this).val());
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                let query = $('#search').val();
                fetchImages(query, page);
            });

        });
    </script>
@endsection
