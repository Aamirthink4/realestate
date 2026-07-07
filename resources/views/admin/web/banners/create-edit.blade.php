@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">{{ isset($banner) ? 'Edit Banner' : 'Add Banner' }}</h4>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Client Service Details</h2>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <form action="{{ isset($banner) ? route('admin.banners.update', $banner->id) : route('admin.banners.store') }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @if(isset($banner))
            @method('PUT')
        @endif

        <div class="row">
            <!-- Title -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $banner->title ?? '') }}" required>
            </div>

            <!-- Sub Title -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Sub Title</label>
                <input type="text" name="sub_title" class="form-control"
                       value="{{ old('sub_title', $banner->sub_title ?? '') }}">
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $banner->description ?? '') }}</textarea>
            </div>

            <!-- Background Image -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Background Image</label>
                <input type="file" name="background_image" class="form-control">

                @if(isset($banner) && $banner->background_image)
                    <img src="{{ asset('storage/' . $banner->background_image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endif
            </div>

            <!-- Image -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">

                @if(isset($banner) && $banner->image)
                    <img src="{{ asset('storage/' . $banner->image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endif
            </div>

            <!--  Order    -->
            <div class="col-md-4 mb-3">
                <label class="form-label">Order</label>
                <input type="number" name="order" class="form-control"
                    value="{{ old('order', $banner->order ?? 0) }}">
            </div>

            <!-- Status -->
            <div class="col-md-4 mb-3 d-flex align-items-center">
                <label class="form-label me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $banner->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>
        </div>

        <button class="btn btn-primary mt-3">
            {{ isset($banner) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
