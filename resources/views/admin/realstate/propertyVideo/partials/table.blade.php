<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Property</th>
            <th>Type</th>
            <th>Video</th>
            <th>Thumbnail</th>
            <th width="180">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($videos as $video)
            <tr>
                <td>{{ $videos->firstItem() + $loop->index }}</td>
                <td>{{ $video->property->title ?? '-' }}</td>
                <td>{{ ucfirst($video->type) }}</td>

                {{-- <td>
                    <a href="{{ $video->video_url }}" target="_blank">View</a>
                </td> --}}
                <td><a href="{{ $video->type === 'upload' ? asset('storage/' . $video->video_url) : $video->video_url }}"
                        target="_blank" class="btn btn-sm btn-info">
                        View
                    </a>
                </td>


                <td>
                    @if ($video->thumbnail)
                        <img src="{{ asset('storage/' . $video->thumbnail) }}" width="60">
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.property-videos.edit', $video->id) }}"
                        class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.property-videos.destroy', $video->id) }}" method="POST"
                        class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this video?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No videos found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $videos->links('pagination::bootstrap-4') }}
</div>
