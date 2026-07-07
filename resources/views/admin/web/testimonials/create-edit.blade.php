@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4 class="mb-3">{{ isset($testimonial) ? 'Edit Testimonial' : 'Add Testimonial' }}</h4>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Client Service Details</h2>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>

    <form method="POST"
          action="{{ isset($testimonial)
                ? route('admin.testimonials.update', $testimonial->id)
                : route('admin.testimonials.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($testimonial) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $testimonial->name ?? '') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Designation</label>
                <input type="text" name="designation" class="form-control"
                       value="{{ old('designation', $testimonial->designation ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control">{{ old('description', $testimonial->description ?? '') }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                @isset($testimonial->image)
                    <img src="{{ asset('storage/' . $testimonial->image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $testimonial->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>
        </div>

        <button class="btn btn-primary">
            {{ isset($testimonial) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
