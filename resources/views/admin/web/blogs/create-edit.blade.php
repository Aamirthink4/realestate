@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4>{{ isset($blog) ? 'Edit Blog' : 'Add Blog' }}</h4>

    <form method="POST"
          action="{{ isset($blog)
                ? route('admin.blogs.update', $blog->id)
                : route('admin.blogs.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($blog) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $blog->title ?? '') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control"
                       value="{{ old('date', isset($blog->date) ? \Carbon\Carbon::parse($blog->date)->format('Y-m-d') : '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea id="description" name="description" rows="5"
                          class="form-control">{{ old('description', $blog->description ?? '') }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                @isset($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}"
                         class="img-thumbnail mt-2" width="120">
                @endisset
            </div>

            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $blog->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>

            <hr>

            <h5>SEO Meta</h5>

            <div class="col-md-6 mb-3">
                <label>Meta Title</label>
                <input type="text" name="meta_title" class="form-control"
                       value="{{ old('meta_title', $blog->meta_title ?? '') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Meta Keyword</label>
                <input type="text" name="meta_keyword" class="form-control"
                       value="{{ old('meta_keyword', $blog->meta_keyword ?? '') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Meta Description</label>
                <textarea name="meta_description" rows="3"
                          class="form-control">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
            </div>
        </div>

        <button class="btn btn-primary">
            {{ isset($blog) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
