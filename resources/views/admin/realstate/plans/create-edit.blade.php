@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-3">
        {{ isset($plan) ? 'Edit Plan' : 'Add Plan' }}
    </h4>

    <form method="POST" action="{{ isset($plan) ? route('admin.userplans.update',$plan->id) : route('admin.userplans.store') }}" enctype="multipart/form-data">
        @csrf
        @isset($plan) @method('PUT') @endisset

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Plan Name</label>
                <input type="text" name="name"
                    class="form-control"
                    value="{{ $plan->name ?? old('name') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Property Limit</label>
                <input type="number" name="property_limit"
                    class="form-control"
                    value="{{ $plan->property_limit ?? old('property_limit') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Price</label>
                <input type="number" step="0.01" name="price"
                    class="form-control"
                    value="{{ $plan->price ?? old('price') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Duration (Days)</label>
                <input type="number" name="duration_days"
                    class="form-control"
                    value="{{ $plan->duration_days ?? old('duration_days') }}">
            </div>
        </div>

        <button class="btn btn-primary">
            {{ isset($plan) ? 'Update' : 'Create' }}
        </button>

    </form>
</div>
@endsection