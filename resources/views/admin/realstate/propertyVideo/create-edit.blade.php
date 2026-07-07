@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4>{{ isset($propertyVideo) ? 'Edit Video' : 'Add Video' }}</h4>

        <form method="POST"
            action="{{ isset($propertyVideo)
                ? route('admin.property-videos.update', $propertyVideo->id)
                : route('admin.property-videos.store') }}"
            enctype="multipart/form-data">

            @csrf
            @isset($propertyVideo)
                @method('PUT')
            @endisset

            <div class="mb-3">
                <label class="form-label">Property</label>

                <select name="property_id" id="property_id" class="form-select">
                    <option value=""></option>

                </select>

                @error('property_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <select name="type" id="video_type" class="form-control" required>
                <option value="youtube" {{ isset($propertyVideo) && $propertyVideo->type == 'youtube' ? 'selected' : '' }}>
                    YouTube
                </option>

                <option value="vimeo" {{ isset($propertyVideo) && $propertyVideo->type == 'vimeo' ? 'selected' : '' }}>
                    Vimeo
                </option>

                <option value="upload" {{ isset($propertyVideo) && $propertyVideo->type == 'upload' ? 'selected' : '' }}>
                    Upload MP4
                </option>
            </select>





            <div class="mb-3" id="video_url_box">
                <label>Video URL</label>
                <input type="text" name="video_url" class="form-control" value="{{ $propertyVideo->video_url ?? '' }}">
            </div>

            <div class="mb-3" id="video_upload_box" style="display:none;">
                <label>Upload Video (MP4)</label>
                <input type="file" name="video_file" class="form-control" accept="video/mp4">
            </div>


            <div class="mb-3">
                <label>Thumbnail</label>
                <input type="file" name="thumbnail" class="form-control">
                @isset($propertyVideo)
                    @if ($propertyVideo->thumbnail)
                        <img src="{{ asset('storage/' . $propertyVideo->thumbnail) }}" width="100" class="mt-2">
                    @endif
                @endisset
            </div>

            <button class="btn btn-success">
                {{ isset($propertyVideo) ? 'Update' : 'Save' }}
            </button>
        </form>

    </div>

@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            let $propertySelect = $('#property_id');

            $propertySelect.select2({
                placeholder: 'Search Property...',
                allowClear: true,
                width: '100%',
                minimumInputLength: 1,

                ajax: {
                    url: "{{ route('admin.properties.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                }
            });

            // ✅ PRESELECT PROPERTY IN EDIT MODE
            @if (isset($propertyVideo))
                let option = new Option(
                    "{{ $propertyVideo->property->title }}",
                    "{{ $propertyVideo->property_id }}",
                    true,
                    true
                );

                $propertySelect.append(option).trigger('change');
            @endif

            $('#video_type').change(function() {
                if ($(this).val() === 'upload') {
                    $('#video_url_box').hide();
                    $('#video_upload_box').show();
                } else {
                    $('#video_upload_box').hide();
                    $('#video_url_box').show();
                }
            });

            // Trigger once for edit mode
            $('#video_type').trigger('change');

        });
    </script>
@endpush
