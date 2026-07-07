@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4>{{ isset($review) ? 'Edit Client Review' : 'Add Client Review' }}</h4>

    <form method="POST" action="{{ isset($review)
                ? route('admin.client-reviews.update', $review->id)
                : route('admin.client-reviews.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($review) @method('PUT') @endisset

        <div class="row">

            <div class="col-md-12 mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $review->title ?? '') }}" required>
            </div>

            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control">{{ old('description', $review->description ?? '') }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Background Image</label>
                <input type="file" name="background_image" class="form-control">
                @isset($review->background_image)
                    <img src="{{ asset('storage/' . $review->background_image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $review->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>

        </div>

        <button class="btn btn-primary mt-2">
            {{ isset($review) ? 'Update' : 'Create' }}
        </button>

    </form>
</div>
@endsection
