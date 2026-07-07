@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

<h4>{{ isset($customer) ? 'Edit Customer' : 'Add Customer' }}</h4>

<form method="POST"
      action="{{ isset($customer)
            ? route('admin.customers.update',$customer->id)
            : route('admin.customers.store') }}">

@csrf
@isset($customer) @method('PUT') @endisset

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name',$customer->name ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email',$customer->email ?? '') }}" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
        @isset($customer)
            <small class="text-muted">Leave blank to keep password</small>
        @endisset
    </div>

    <div class="col-md-6 mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
</div>

<button class="btn btn-primary">
    {{ isset($customer) ? 'Update' : 'Create' }}
</button>

</form>
</div>
@endsection
