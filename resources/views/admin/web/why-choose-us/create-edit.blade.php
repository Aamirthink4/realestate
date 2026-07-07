@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">
    <h4 class="mb-3">{{ isset($item) ? 'Edit Item' : 'Add Item' }}</h4>

     <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Client Service Details</h2>
        <a href="{{ route('admin.why-choose-us.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>


    <form method="POST"
          action="{{ isset($item)
                ? route('admin.why-choose-us.update', $item->id)
                : route('admin.why-choose-us.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($item) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-12 mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $item->title ?? '') }}" required>
            </div>

            <div class="col-md-12 mb-3">
                <label>Description</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control">{{ old('description', $item->description ?? '') }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label>Icon</label>
                <input type="file" name="icon" class="form-control">
                @isset($item->icon)
                    <img src="{{ asset('storage/' . $item->icon)     }}"
                         class="img-thumbnail mt-2" width="80">
                @endisset
            </div>

            <div class="col-md-6 mb-3 d-flex align-items-center">
                <label class="me-2">Status</label>
                <input type="checkbox" name="status" value="1"
                       {{ old('status', $item->status ?? true) ? 'checked' : '' }}>
                <span class="ms-1">Active</span>
            </div>
        </div>

        <button class="btn btn-primary">
            {{ isset($item) ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
