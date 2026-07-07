@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4>{{ isset($service) ? 'Edit Product Service' : 'Add Product Service' }}</h4>

    <form method="POST"
          action="{{ isset($service)
                ? route('admin.product-services.update', $service->id)
                : route('admin.product-services.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($service) @method('PUT') @endisset

        <div class="row">

            <!-- Title -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $service->title ?? '') }}"
                       required>
            </div>

            <!-- Home Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Home Description</label>
                <textarea id="home_description" name="home_description"
                          rows="4"
                          class="form-control">{{ old('home_description', $service->home_description ?? '') }}</textarea>
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description"
                          rows="4"
                          class="form-control">{{ old('description', $service->description ?? '') }}</textarea>
            </div>

            <!-- Image One -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Image One</label>
                <input type="file" name="image_one" class="form-control">
                @isset($service->image_one)
                    <img src="{{ asset('storage/' . $service->image_one) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <!-- Image Two -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Image Two</label>
                <input type="file" name="image_two" class="form-control">
                @isset($service->image_two)
                    <img src="{{ asset('storage/' . $service->image_two) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <!-- Image Three -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Image Three</label>
                <input type="file" name="image_three" class="form-control">
                @isset($service->image_three)
                    <img src="{{ asset('storage/' . $service->image_three) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <!-- Banner Image -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Banner Image</label>
                <input type="file" name="banner_image" class="form-control">
                @isset($service->banner_image)
                    <img src="{{ asset('storage/' . $service->banner_image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <!-- Status -->
            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="form-label me-2">Status</label>
                <input type="checkbox"
                       name="status"
                       value="1"
                       {{ old('status', $service->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>

        </div>

        <button class="btn btn-primary">
            {{ isset($service) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
