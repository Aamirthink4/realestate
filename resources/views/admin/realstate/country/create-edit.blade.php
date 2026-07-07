@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">
        {{ isset($countries) ? 'Edit Country' : 'Add Country' }}
    </h4>

    <form method="POST"
          action="{{ isset($country)
                ? route('admin.country.update', $country->id)
                : route('admin.country.store') }}"
          enctype="multipart/form-data">

        @csrf
        @isset($country) @method('PUT') @endisset

       <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="country_name" class="form-control"
                value="{{ old('country_name', $country->country_name ?? '') }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" {{ (old('status', $country->status ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                <option value="0" {{ (old('status', $country->status ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>

    <button class="btn btn-primary">
        {{ isset($country) ? 'Update' : 'Create' }}
    </button>

    </form>
</div>
@endsection
