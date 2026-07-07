@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4 class="mb-3">
            {{ isset($cities) ? 'Edit City' : 'Add City' }}
        </h4>

        <form method="POST"
            action="{{ isset($city) ? route('admin.cities.update', $city->id) : route('admin.cities.store') }}"
            enctype="multipart/form-data">

            @csrf
            @isset($city)
                @method('PUT')
            @endisset
            <select name="state_id" class="form-control" required>
                <option value="">Select State</option>
                @foreach ($states as $state)
                    <option value="{{ $state->id }}"
                        {{ old('state_id', $city->state_id ?? '') == $state->id ? 'selected' : '' }}>
                        {{ $state->state_name }}
                    </option>
                @endforeach
            </select>


            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="city_name" class="form-control"
                        value="{{ old('city_name', $city->city_name ?? '') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $city->status ?? 1) == 1 ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('status', $city->status ?? 1) == 0 ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>
            </div>

            <button class="btn btn-primary">
                {{ isset($city) ? 'Update' : 'Create' }}
            </button>

        </form>
    </div>
@endsection
