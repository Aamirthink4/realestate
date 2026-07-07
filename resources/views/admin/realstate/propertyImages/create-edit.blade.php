@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">
        {{ isset($propertyImage) ? 'Edit Property Image' : 'Add Property Image' }}
    </h4>

    <form method="POST"
        action="{{ isset($propertyImage)
                ? route('admin.property-images.update', $propertyImage->id)
                : route('admin.property-images.store') }}"
        enctype="multipart/form-data">

        @csrf
        @isset($propertyImage)
        @method('PUT')
        @endisset

        <div class="row">

            {{-- Property --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Property</label>

                <select name="property_id" id="property_id" class="form-select">
                    <option value=""></option>

                </select>

                @error('property_id')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>



            {{-- Multiple Images --}}
            @if (!isset($propertyImage))
            <div class="col-md-6 mb-3">
                <label class="form-label">Property Images</label>
                <input type="file" name="images[]" class="form-control" multiple required>
            </div>
            @endif


            @if (isset($propertyImage))
            <div class="col-md-6 mb-3">
                <label class="form-label">Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <!-- <div class="mt-2">
                <img src="{{ asset('storage/' . $propertyImage->image) }}" width="120" class="img-thumbnail">
            </div> -->
            @endif



            {{-- Featured --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Featured Image</label>
                <select name="is_featured" class="form-select">
                    <option value="0"
                        {{ old('is_featured', $propertyImage->is_featured ?? 0) == 0 ? 'selected' : '' }}>
                        No
                    </option>
                    <option value="1"
                        {{ old('is_featured', $propertyImage->is_featured ?? 0) == 1 ? 'selected' : '' }}>
                        Yes
                    </option>
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="1" {{ old('status', $propertyImage->status ?? 1) == 1 ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="0" {{ old('status', $propertyImage->status ?? 1) == 0 ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

        </div>

        <button class="btn btn-primary">
            {{ isset($propertyImage) ? 'Update' : 'Create' }}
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
            // minimumInputLength: 1,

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
        @if(isset($propertyImage) && $propertyImage -> property)
        let option = new Option(
            "{{ $propertyImage->property->title }}",
            "{{ $propertyImage->property_id }}",
            true,
            true
        );

        $propertySelect.append(option).trigger('change');
        @endif

    });
</script>
@endpush