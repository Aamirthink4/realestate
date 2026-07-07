@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4 class="mb-3">
            {{ isset($states) ? 'Edit State' : 'Add State' }}
        </h4>

        <form method="POST"
            action="{{ isset($state) ? route('admin.states.update', $state->id) : route('admin.states.store') }}"
            enctype="multipart/form-data">

            @csrf
            @isset($state)
                @method('PUT')
            @endisset

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="state_name" class="form-control"
                        value="{{ old('state_name', $state->state_name ?? '') }}">
                    @error('state_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $state->status ?? 1) == 1 ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('status', $state->status ?? 1) == 0 ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>
            </div>

            <button class="btn btn-primary">
                {{ isset($state) ? 'Update' : 'Create' }}
            </button>

        </form>
    </div>
@endsection
