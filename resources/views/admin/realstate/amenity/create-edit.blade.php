@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4 class="mb-3">
            {{ isset($amenities) ? 'Edit Amenity' : 'Add Amenity' }}
        </h4>

        <form method="POST"
            action="{{ isset($amenity) ? route('admin.amenities.update', $amenity->id) : route('admin.amenities.store') }}"
            enctype="multipart/form-data">

            @csrf
            @isset($amenity)
                @method('PUT')
            @endisset

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $amenity->name ?? '') }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $amenity->status ?? 1) == 1 ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('status', $amenity->status ?? 1) == 0 ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>
            </div>

            <button class="btn btn-primary">
                {{ isset($amenity) ? 'Update' : 'Create' }}
            </button>

        </form>
    </div>
@endsection
