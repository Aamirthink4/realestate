@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">{{ isset($about) ? 'Edit About Us' : 'Add About Us' }}</h4>

     <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Client Service Details</h2>
        <a href="{{ route('admin.about-us.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <form action="{{ isset($about) ? route('admin.about-us.update', $about->id) : route('admin.about-us.store') }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @if(isset($about))
            @method('PUT')
        @endif

        <div class="row">
            <!-- Title -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $about->title ?? '') }}" required>
            </div>

            <!-- Description -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $about->description ?? '') }}</textarea>
            </div>

            <!-- Image -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">

                @if(isset($about) && $about->image)
                    <img src="{{ asset('storage/' . $about->image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endif
            </div>

            <!-- Status -->
            <div class="col-md-4 mb-3 d-flex align-items-center">
                <label class="form-label me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $about->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>
        </div>

        <button class="btn btn-primary mt-3">
            {{ isset($about) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
