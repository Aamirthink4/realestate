@extends('admin.layouts.master')

@section('content')
    <div class="card p-4 shadow-sm">

        <h4 class="mb-3">
            {{ isset($areas) ? 'Edit Area' : 'Add Area' }}
        </h4>

        <form method="POST"
            action="{{ isset($area) ? route('admin.areas.update', $area->id) : route('admin.areas.store') }}">
            @csrf
            @isset($area)
                @method('PUT')
            @endisset

            <div class="row">
                <!-- STATE -->
                <div class="col-md-6 mb-3">
                    <label>State</label>
                    <select name="state_id" id="state" class="form-control" required>
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->id }}"
                                {{ old('state_id', $area->state_id ?? '') == $state->id ? 'selected' : '' }}>
                                {{ $state->state_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- CITY -->
                <div class="col-md-6 mb-3">
                    <label>City</label>
                    <select name="city_id" id="city" class="form-control" required>
                        <option value="">Select City</option>
                        {{-- Cities loaded via AJAX --}}
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Area</label>
                    <input type="text" name="area_name" class="form-control"
                        value="{{ old('area_name', $area->area_name ?? '') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1" {{ old('status', $area->status ?? 1) == 1 ? 'selected' : '' }}>Active
                        </option>
                        <option value="0" {{ old('status', $area->status ?? 1) == 0 ? 'selected' : '' }}>Inactive
                        </option>
                    </select>
                </div>
            </div>

            <button class="btn btn-primary">
                {{ isset($area) ? 'Update' : 'Create' }}
            </button>
        </form>

    </div>

    <script>
    $(document).ready(function () {

        function loadCities(stateId, selectedCity = null) {
            $('#city').html('<option value="">Loading...</option>');

            $.get("{{ url('admin/get-cities') }}/" + stateId, function (data) {
                let options = '<option value="">Select City</option>';

                data.forEach(city => {
                    let selected = selectedCity == city.id ? 'selected' : '';
                    options += `<option value="${city.id}" ${selected}>${city.city_name}</option>`;
                });

                $('#city').html(options);
            });
        }

        // On state change
        $('#state').change(function () {
            let stateId = $(this).val();
            if (stateId) {
                loadCities(stateId);
            } else {
                $('#city').html('<option value="">Select City</option>');
            }
        });

        // Edit page: auto load cities
        @if(isset($area))
            loadCities('{{ $area->state_id }}', '{{ $area->city_id }}');
        @endif

    });
</script>

@endsection
