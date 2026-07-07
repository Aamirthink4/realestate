@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4>{{ isset($serviceArea) ? 'Edit Service Area' : 'Add Service Area' }}</h4>

    <form method="POST"
          action="{{ isset($serviceArea)
                ? route('admin.service-areas.update', $serviceArea->id)
                : route('admin.service-areas.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($serviceArea) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-12 mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $serviceArea->title ?? '') }}" required>
            </div>

            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control">{{ old('description', $serviceArea->description ?? '') }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Background Image</label>
                <input type="file" name="background_image" class="form-control">
                @isset($serviceArea->background_image)
                    <img src="{{ asset('storage/' . $serviceArea->background_image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <div class="col-md-6 mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                @isset($serviceArea->image)
                    <img src="{{ asset('storage/' . $serviceArea->image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $serviceArea->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>
        </div>

        <button class="btn btn-primary">
            {{ isset($serviceArea) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
