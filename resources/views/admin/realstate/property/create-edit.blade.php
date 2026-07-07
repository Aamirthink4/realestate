@extends('admin.layouts.master')

@section('content')
<div class="card p-4 shadow-sm">

    <h4 class="mb-4">
        {{ isset($property) ? 'Edit Property' : 'Add Property' }}
    </h4>
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('admin.properties.index') }}" class="btn btn-primary">
            Back
        </a>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
        action="{{ isset($property) ? route('admin.properties.update', $property->id) : route('admin.properties.store') }}"
        enctype="multipart/form-data">

        @csrf
        @isset($property)
        @method('PUT')
        @endisset

        <div class="row">

            <!-- <div class="col-md-4 mb-3">
                        <label class="form-label">State</label>
                        <select name="state_id" id="state_id" class="form-select">
                            <option value="">Select State</option>
                            @foreach ($states as $state)
    <option value="{{ $state->id }}"
                                    {{ old('state_id', $property->state_id ?? '') == $state->id ? 'selected' : '' }}>
                                    {{ $state->state_name }}
                                </option>
    @endforeach
                        </select>
                        <x-form-error name="state_id" />
                    </div> -->

            <div class="col-md-4 mb-3">
                <label class="form-label">State</label>

                <select name="state_id" id="state_id" class="form-select @error('state_id') is-invalid @enderror">

                    <option value="">Select State</option>

                    @foreach ($states as $state)
                    <option value="{{ $state->id }}"
                        {{ old('state_id', $property->state_id ?? '') == $state->id ? 'selected' : '' }}>
                        {{ $state->state_name }}
                    </option>
                    @endforeach
                </select>

                <x-form-error name="state_id" />
            </div>


            <div class="col-md-4 mb-3">
                <label class="form-label">City</label>
                <select name="city_id" id="city_id" class="form-select @error('city_id') is-invalid @enderror">
                    <option value="">Select City</option>
                </select>
                <x-form-error name="city_id" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Area</label>
                <select name="area_id" id="area_id" class="form-select @error('area_id') is-invalid @enderror">
                    <option value="">Select Area</option>
                </select>
                <x-form-error name="area_id" />
            </div>

            <!-- Address -->
            <div class="col-md-12 mb-3">
                <label class="form-label">Address</label>
                <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $property->address ?? '') }}</textarea>
                <x-form-error name="address" />
            </div>



            {{-- Title --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Property Title</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $property->title ?? '') }}" placeholder="Enter Property Title">
                <x-form-error name="title" />
            </div>

            {{-- Slug --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                    value="{{ old('slug', $property->slug ?? '') }}" placeholder="Enter Slug">
                <x-form-error name="slug" />
            </div>

            {{-- Purpose --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Purpose</label>
                <select name="property_purpose" id="property_purpose" class="form-select @error('property_purpose') is-invalid @enderror">
                    <option value="">Select Purpose</option>
                    <option value="sell"
                        {{ old('property_purpose', $property->property_purpose ?? '') == 'sell' ? 'selected' : '' }}>
                        Sell
                    </option>
                    <option value="rent"
                        {{ old('property_purpose', $property->property_purpose ?? '') == 'rent' ? 'selected' : '' }}>
                        Rent
                    </option>
                </select>
                <x-form-error name="property_purpose" />
            </div>

            {{-- Property Type --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Property Type</label>
                <select name="property_type" class="form-select @error('property_type') is-invalid @enderror">
                    <option value="">Select Property Type</option>
                    <option value="apartment"
                        {{ old('property_type', $property->property_type ?? '') == 'apartment' ? 'selected' : '' }}>
                        Apartment
                    </option>
                    <option value="villa"
                        {{ old('property_type', $property->property_type ?? '') == 'villa' ? 'selected' : '' }}>
                        Villa
                    </option>
                    <option value="plot"
                        {{ old('property_type', $property->property_type ?? '') == 'plot' ? 'selected' : '' }}>Plot
                    </option>
                    <option value="commercial"
                        {{ old('property_type', $property->property_type ?? '') == 'commercial' ? 'selected' : '' }}>
                        Commercial
                    </option>
                </select>
                <x-form-error name="property_type" />
            </div>

            <div class="row d-none" id="residential-rent-fields">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Available For</label>
                    <select name="available_for" class="form-select">
                        <option value="">Select</option>
                        <option value="family"
                            {{ old('available_for', $property->available_for ?? '') == 'family' ? 'selected' : '' }}>
                            Family Only
                        </option>
                        <option value="bachelors"
                            {{ old('available_for', $property->available_for ?? '') == 'bachelors' ? 'selected' : '' }}>
                            Bachelors
                        </option>
                        <option value="anyone"
                            {{ old('available_for', $property->available_for ?? '') == 'anyone' ? 'selected' : '' }}>
                            Anyone
                        </option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Available From</label>
                    <input type="date"
                        name="available_from"
                        value="{{ old('available_from', $property->available_from ?? '') }}"
                        class="form-control">
                </div>
            </div>

            <div class="row d-none" id="commercial-rent-fields">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Lease Duration</label>
                    <select name="lease_duration" class="form-select">
                        <option value="">Select</option>
                        <option value="11_months"
                            {{ old('lease_duration', $property->lease_duration ?? '') == '11_months' ? 'selected' : '' }}>
                            11 Months
                        </option>
                        <option value="3_years"
                            {{ old('lease_duration', $property->lease_duration ?? '') == '3_years' ? 'selected' : '' }}>
                            3 Years
                        </option>
                        <option value="5_years"
                            {{ old('lease_duration', $property->lease_duration ?? '') == '5_years' ? 'selected' : '' }}>
                            5 Years
                        </option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Security Deposit</label>
                    <input type="number"
                        name="security_deposit"
                        value="{{ old('security_deposit', $property->security_deposit ?? '') }}"
                        class="form-control">
                </div>

            </div>

            <div class="col-md-4 mb-3" id="furnishing-field">
                <label class="form-label">Furnishing</label>
                <select name="furnishing" class="form-select">
                    <option value="">Select</option>

                    <option value="furnished"
                        {{ old('furnishing', $property->furnishing ?? '') == 'furnished' ? 'selected' : '' }}>
                        Furnished
                    </option>

                    <option value="semifurnished"
                        {{ old('furnishing', $property->furnishing ?? '') == 'semifurnished' ? 'selected' : '' }}>
                        Semi Furnished
                    </option>

                    <option value="unfurnished"
                        {{ old('furnishing', $property->furnishing ?? '') == 'unfurnished' ? 'selected' : '' }}>
                        Unfurnished
                    </option>

                    <option value="bare_shell"
                        {{ old('furnishing', $property->furnishing ?? '') == 'bare_shell' ? 'selected' : '' }}>
                        Bare Shell (Commercial)
                    </option>
                </select>
            </div>


            {{-- Price --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                    value="{{ old('price', $property->price ?? '') }}" placeholder="Enter Price">
                <x-form-error name="price" />
            </div>

            {{-- Price Type --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Price Type</label>

                <select name="price_type" class="form-select @error('price_type') is-invalid @enderror">
                    <option value="">Select Price Type</option>
                    <option value="fixed"
                        {{ old('price_type', $property->price_type ?? '') == 'fixed' ? 'selected' : '' }}>
                        Fixed</option>
                    <option value="negotiable"
                        {{ old('price_type', $property->price_type ?? '') == 'negotiable' ? 'selected' : '' }}>
                        Negotiable</option>
                </select>
                <x-form-error name="price_type" />
            </div>

            {{-- Area --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Area Size</label>
                <input type="number" name="area_size" class="form-control @error('area_size') is-invalid @enderror"
                    value="{{ old('area_size', $property->area_size ?? '') }}" placeholder="Enter Area Size">
                <x-form-error name="area_size" />
            </div>

            {{-- Area Unit --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Area Unit</label>
                <select name="area_unit" class="form-select @error('area_unit') is-invalid @enderror">
                    <option value="">Select Area Unit</option>
                    <option value="Sqft"
                        {{ old('area_unit', $property->area_unit ?? '') == 'Sqft' ? 'selected' : '' }}>Sqft</option>
                    <option value="Sqm"
                        {{ old('area_unit', $property->area_unit ?? '') == 'Sqm' ? 'selected' : '' }}>Sqm</option>
                </select>
                <x-form-error name="area_unit" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Amenities</label>

                <select name="amenities[]" class="form-control select2" multiple>
                    @foreach($amenities as $amenity)
                    <option value="{{ $amenity->id }}"
                        @isset($property)
                        {{ $property->amenities->contains($amenity->id) ? 'selected' : '' }}
                        @endisset>
                        {{ $amenity->name }}
                    </option>
                    @endforeach
                </select>
            </div>



            <!-- residential portion -->

            <div class="row property-group" id="residential-fields">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kitchen</label>
                    <input type="number" name="kitchens"
                        class="form-control @error('kitchen') is-invalid @enderror"
                        value="{{ old('kitchens', $property->kitchens ?? '') }}" placeholder="Enter Kitchen">
                    <x-form-error name="kitchens" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Bedrooms</label>
                    <input type="number" name="bedrooms"
                        class="form-control @error('bedrooms') is-invalid @enderror"
                        value="{{ old('bedrooms', $property->bedrooms ?? '') }}" placeholder="Enter Bedrooms">
                    <x-form-error name="bedrooms" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Bathrooms</label>
                    <input type="number" name="bathrooms"
                        class="form-control @error('bathrooms') is-invalid @enderror"
                        value="{{ old('bathrooms', $property->bathrooms ?? '') }}" placeholder="Enter Bathrooms">
                    <x-form-error name="bathrooms" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Balconies</label>
                    <input type="number" name="balconies"
                        class="form-control @error('balconies') is-invalid @enderror"
                        value="{{ old('balconies', $property->balconies ?? '') }}" placeholder="Enter Balconies">
                    <x-form-error name="balconies" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Floors</label>
                    <input type="number" name="floors" class="form-control @error('floors') is-invalid @enderror"
                        value="{{ old('floors', $property->floors ?? '') }}" placeholder="Enter Floors">
                    <x-form-error name="floors" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Parking</label>
                    <select name="parking" class="form-select @error('parking') is-invalid @enderror">
                        <option value="">Select Parking</option>
                        <option value="1" {{ old('parking', $property->parking ?? '') == 1 ? 'selected' : '' }}>
                            Yes
                        </option>
                        <option value="0" {{ old('parking', $property->parking ?? '') == 0 ? 'selected' : '' }}>
                            No
                        </option>
                    </select>
                    <x-form-error name="parking" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Lift</label>
                    <select name="lift" class="form-select @error('lift') is-invalid @enderror">
                        <option value="">Select Lift</option>
                        <option value="1" {{ old('lift', $property->lift ?? '') == 1 ? 'selected' : '' }}>
                            Yes
                        </option>
                        <option value="0" {{ old('lift', $property->lift ?? '') == 0 ? 'selected' : '' }}>
                            No
                        </option>
                    </select>
                    <x-form-error name="lift" />
                </div>
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">Places Nearby</label>

                <div id="nearby-wrapper">

                    @if(isset($property) && $property->nearbyPlaces->count())
                    @foreach($property->nearbyPlaces as $place)
                    <div class="nearby-item row mb-2 align-items-center">

                        <div class="col-md-5">
                            <input type="text"
                                name="nearby_places[]"
                                value="{{ $place->place_name }}"
                                class="form-control"
                                placeholder="Place Name">
                        </div>

                        <div class="col-md-4">
                            <select name="nearby_types[]" class="form-control">
                                <option value="">Select Type</option>
                                <option value="metro" {{ $place->place_type == 'metro' ? 'selected' : '' }}>Metro</option>
                                <option value="school" {{ $place->place_type == 'school' ? 'selected' : '' }}>School</option>
                                <option value="hospital" {{ $place->place_type == 'hospital' ? 'selected' : '' }}>Hospital</option>
                                <option value="mall" {{ $place->place_type == 'mall' ? 'selected' : '' }}>Mall</option>
                                <option value="highway" {{ $place->place_type == 'highway' ? 'selected' : '' }}>Highway</option>
                                <option value="market" {{ $place->place_type == 'market' ? 'selected' : '' }}>Market</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-place">X</button>
                        </div>

                    </div>
                    @endforeach
                    @else
                    {{-- First empty row for new property --}}
                    <div class="nearby-item row mb-2 align-items-center">

                        <div class="col-md-5">
                            <input type="text"
                                name="nearby_places[]"
                                class="form-control"
                                placeholder="Place Name">
                        </div>

                        <div class="col-md-4">
                            <select name="nearby_types[]" class="form-control">
                                <option value="">Select Type</option>
                                <option value="metro">Metro</option>
                                <option value="school">School</option>
                                <option value="hospital">Hospital</option>
                                <option value="mall">Mall</option>
                                <option value="highway">Highway</option>
                                <option value="market">Market</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-place">X</button>
                        </div>

                    </div>
                    @endif

                </div>

                <button type="button" class="btn btn-sm btn-primary mt-2" id="add-place">
                    + Add Place
                </button>
            </div>



            <!-- commercial portion -->
            <div class="row property-group d-none" id="commercial-fields">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Office Type</label>
                    <select name="office_type" class="form-select @error('office_type') is-invalid @enderror">
                        <option value="">Select</option>
                        <option value="shop"
                            {{ old('office_type', $property->office_type ?? '') == 'shop' ? 'selected' : '' }}>Shop
                        </option>
                        <option value="office"
                            {{ old('office_type', $property->office_type ?? '') == 'office' ? 'selected' : '' }}>Office
                        </option>
                        <option value="warehouse"
                            {{ old('office_type', $property->office_type ?? '') == 'warehouse' ? 'selected' : '' }}>
                            Warehouse</option>
                    </select>
                    <x-form-error name="office_type" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Commercial Parking</label>
                    <select name="commercial_parking"
                        class="form-select @error('commercial_parking') is-invalid @enderror">
                        <option value="">Select</option>
                        <option value="1"
                            {{ old('commercial_parking', $property->commercial_parking ?? '') == 1 ? 'selected' : '' }}>
                            Yes </option>
                        <option value="0"
                            {{ old('commercial_parking', $property->commercial_parking ?? '') == 0 ? 'selected' : '' }}>
                            No </option>
                    </select>
                    <x-form-error name="commercial_parking" />
                </div>
            </div>

            <!-- plot fields -->
            <div class="row property-group d-none" id="plot-fields">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Plot Type</label>
                    <select name="plot_type" class="form-select @error('plot_type') is-invalid @enderror">
                        <option value="">Select plot type</option>
                        <option value="residential"
                            {{ old('residential', $property->plot_type ?? '') == 'residential' ? 'selected' : '' }}>
                            Residential</option>
                        <option value="commercial"
                            {{ old('commercial', $property->plot_type ?? '') == 'commercial' ? 'selected' : '' }}>
                            Commercial</option>
                        <option value="Agricultural"
                            {{ old('Agricultural', $property->plot_type ?? '') == 'agricultural' ? 'selected' : '' }}>
                            Agricultural</option>
                    </select>
                    <x-form-error name="plot_type" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Water Available</label>
                    <select name="water_available"
                        class="form-select @error('water_available') is-invalid @enderror">
                        <option value="">Select water available</option>
                        <option value="1"
                            {{ old('water_available', $property->water_available ?? '') == 1 ? 'selected' : '' }}>Yes
                        </option>
                        <option value="0"
                            {{ old('water_available', $property->water_available ?? '') == 0 ? 'selected' : '' }}>No
                        </option>
                    </select>
                    <x-form-error name="water_available" />
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Electricity Available</label>
                    <select name="electricity_available"
                        class="form-select @error('electricity_available') is-invalid @enderror">
                        <option value="">Select Electricity Available</option>
                        <option value="1"
                            {{ old('electricity_available', $property->electricity_available ?? '') == 1 ? 'selected' : '' }}>
                            Yes</option>
                        <option value="0"
                            {{ old('electricity_available', $property->electricity_available ?? '') == 0 ? 'selected' : '' }}>
                            No</option>
                    </select>
                    <x-form-error name="electricity_available" />
                </div>
            </div>

            {{-- Property Facing --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Facing</label>
                <select name="facing" class="form-select @error('facing') is-invalid @enderror">
                    <option value="">Select Property Facing</option>
                    <option value="east" {{ old('facing', $property->facing ?? '') == 'east' ? 'selected' : '' }}>
                        East
                    </option>
                    <option value="west" {{ old('facing', $property->facing ?? '') == 'west' ? 'selected' : '' }}>
                        West
                    </option>
                    <option value="north" {{ old('facing', $property->facing ?? '') == 'north' ? 'selected' : '' }}>
                        North
                    </option>
                    <option value="south" {{ old('facing', $property->facing ?? '') == 'south' ? 'selected' : '' }}>
                        South
                    </option>

                </select>
                <x-form-error name="facing" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Ownership Types</label>
                <select name="ownership_type" class="form-select @error('ownership_type') is-invalid @enderror">
                    <option value="">Select Ownership Types</option>
                    <option value="freehold"
                        {{ old('ownership_type', $property->ownership_type ?? '') == 'freehold' ? 'selected' : '' }}>
                        Freehold
                    </option>
                    <option value="leasehold"
                        {{ old('ownership_type', $property->ownership_type ?? '') == 'leasehold' ? 'selected' : '' }}>
                        Leasehold
                    </option>
                </select>
                <x-form-error name="ownership_type" />
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Property Age</label>
                <input type="number" name="property_age"
                    class="form-control @error('property_age') is-invalid @enderror"
                    value="{{ old('property_age', $property->property_age ?? '') }}"
                    placeholder="Enter Property Age">
                <x-form-error name="property_age" />
            </div>

            {{-- Description --}}
            <div class="col-md-12 mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description" rows="8"
                    class="form-control @error('description') is-invalid @enderror">{{ old('description', $property->description ?? '') }}</textarea>
                <x-form-error name="description" />
            </div>

            {{-- Upload Images --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Property Images</label>
                <input type="file" name="images[]" class="form-control @error('price') is-invalid @enderror"
                    multiple accept="image/*">
                <small class="text-muted">You can upload multiple images</small>
            </div>

            {{-- Existing Images (EDIT MODE) --}}
            @if (isset($property) && !empty($property->images) && count($property->images) > 0)
            <div class="col-md-12 mb-3">
                <label class="form-label">Existing Images</label>

                <div class="d-flex flex-wrap gap-2">
                    @foreach ($property->images as $image)
                    <div class="position-relative">

                        <img src="{{ asset('storage/properties/' . $image) }}" width="120" height="90"
                            class="rounded border" alt="image not found">

                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0"
                            onclick="deleteImage('{{ route('admin.properties.image.delete', [$property->id, $image]) }}')">
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif


            {{-- Featured --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">Featured</label>
                <select name="is_featured" class="form-select @error('price') is-invalid @enderror">
                    <option value="0"
                        {{ old('is_featured', $property->is_featured ?? 0) == 0 ? 'selected' : '' }}>No</option>
                    <option value="1"
                        {{ old('is_featured', $property->is_featured ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                </select>
            </div>

            {{-- Status --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Property Status</label>
                <select name="property_status" class="form-select @error('price') is-invalid @enderror">

                    <option value="" disabled
                        {{ old('property_status', $property->property_status ?? '') === '' ? 'selected' : '' }}>
                        Select Property Status
                    </option>

                    <option value="1"
                        {{ old('property_status', $property->property_status ?? '') == '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0"
                        {{ old('property_status', $property->property_status ?? '') == '0' ? 'selected' : '' }}>
                        Inactive
                    </option>

                    <option value="2"
                        {{ old('property_status', $property->property_status ?? '') == '2' ? 'selected' : '' }}>
                        Sold
                    </option>
                </select>
            </div>


            <!-- <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1"
                                {{ old('status', $property->status ?? 1) == 1 ? 'selected' : '' }}>Active
                            </option>
                            <option value="0"
                                {{ old('status', $property->status ?? 1) == 0 ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div> -->
        </div>
        <div class="btn-update">

            <button class="btn btn-primary">
                {{ isset($property) ? 'Update Property' : 'Create Property' }}
            </button>

    </form>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select Amenities",
            allowClear: true,
            width: '100%'
        });
    });

    document.addEventListener('DOMContentLoaded', function() {

        const stateSelect = document.getElementById('state_id');
        const citySelect = document.getElementById('city_id');
        const areaSelect = document.getElementById('area_id');

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
        }

        function loadCities(stateId, selectedCity = null) {
            if (!stateId) return;

            fetch(`/admin/get-cities/${stateId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(citySelect, 'Select City');
                    resetSelect(areaSelect, 'Select Area');

                    data.forEach(city => {
                        const option = new Option(city.city_name, city.id);
                        if (selectedCity && selectedCity == city.id) {
                            option.selected = true;
                        }
                        citySelect.add(option);
                    });
                });
        }

        function loadAreas(cityId, selectedArea = null) {
            if (!cityId) return;

            fetch(`/admin/get-areas/${cityId}`)
                .then(res => res.json())
                .then(data => {
                    resetSelect(areaSelect, 'Select Area');

                    data.forEach(area => {
                        const option = new Option(area.area_name, area.id);
                        if (selectedArea && selectedArea == area.id) {
                            option.selected = true;
                        }
                        areaSelect.add(option);
                    });
                });
        }

        stateSelect.addEventListener('change', function() {
            loadCities(this.value);
        });

        citySelect.addEventListener('change', function() {
            loadAreas(this.value);
        });

        const selectedState = stateSelect.value;
        const selectedCity = citySelect.value;
        const selectedArea = areaSelect.value;

        if (selectedState && !selectedCity) {
            loadCities(selectedState);
        }

        if (selectedCity && !selectedArea) {
            loadAreas(selectedCity);
        }
    });

    document.addEventListener('DOMContentLoaded', function() {

        const stateSelect = document.getElementById('state_id');
        const citySelect = document.getElementById('city_id');
        const areaSelect = document.getElementById('area_id');

        const selectedCity = "{{ old('city_id', $property->city_id ?? '') }}";
        const selectedArea = "{{ old('area_id', $property->area_id ?? '') }}";

        function resetSelect(select, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
        }

        function loadCities(stateId) {
            if (!stateId) return;

            fetch(`/admin/get-cities/${stateId}`)
                .then(res => res.json())
                .then(cities => {
                    resetSelect(citySelect, 'Select City');
                    resetSelect(areaSelect, 'Select Area');

                    cities.forEach(city => {
                        const option = new Option(city.city_name, city.id);
                        if (city.id == selectedCity) option.selected = true;
                        citySelect.add(option);
                    });

                    if (selectedCity) {
                        loadAreas(selectedCity);
                    }
                });
        }

        function loadAreas(cityId) {
            if (!cityId) return;

            fetch(`/admin/get-areas/${cityId}`)
                .then(res => res.json())
                .then(areas => {
                    resetSelect(areaSelect, 'Select Area');

                    areas.forEach(area => {
                        const option = new Option(area.area_name, area.id);
                        if (area.id == selectedArea) option.selected = true;
                        areaSelect.add(option);
                    });
                });
        }

        stateSelect.addEventListener('change', () => loadCities(stateSelect.value));
        citySelect.addEventListener('change', () => loadAreas(citySelect.value));

        if (stateSelect.value) {
            loadCities(stateSelect.value);
        }
    });


    function deleteImage(url) {
        if (!confirm('Delete this image?')) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        form.innerHTML = `
        @csrf
        <input type="hidden" name="_method" value="DELETE">
    `;

        document.body.appendChild(form);
        form.submit();
    }

    document.addEventListener('DOMContentLoaded', function() {

        const propertyType = document.querySelector('select[name="property_type"]');
        const propertyPurpose = document.getElementById('property_purpose');

        const residential = document.getElementById('residential-fields');
        const commercial = document.getElementById('commercial-fields');
        const plot = document.getElementById('plot-fields');

        const residentialRent = document.getElementById('residential-rent-fields');
        const commercialRent = document.getElementById('commercial-rent-fields');

        function hideAll() {
            residential?.classList.add('d-none');
            commercial?.classList.add('d-none');
            plot?.classList.add('d-none');
            residentialRent?.classList.add('d-none');
            commercialRent?.classList.add('d-none');
        }

        function toggleFields() {

            hideAll();

            const type = propertyType.value;
            const purpose = propertyPurpose.value;

            // Residential
            if (type === 'apartment' || type === 'villa') {
                residential?.classList.remove('d-none');

                if (purpose === 'rent') {
                    residentialRent?.classList.remove('d-none');
                }
            }

            // Commercial
            else if (type === 'commercial') {
                commercial?.classList.remove('d-none');

                if (purpose === 'rent') {
                    commercialRent?.classList.remove('d-none');
                }
            }

            // Plot
            else if (type === 'plot') {
                plot?.classList.remove('d-none');
            }
        }

        propertyType?.addEventListener('change', toggleFields);
        propertyPurpose?.addEventListener('change', toggleFields);

        // Edit Mode Fix
        toggleFields();
    });

    document.addEventListener("DOMContentLoaded", function() {

        function toggleFurnishing() {
            let type = document.querySelector('[name="property_type"]').value;
            let furnishingField = document.getElementById('furnishing-field');

            if (type === 'plot') {
                furnishingField.classList.add('d-none');

                // Clear value when hidden
                document.querySelector('[name="furnishing"]').value = '';
            } else {
                furnishingField.classList.remove('d-none');
            }
        }

        document.querySelector('[name="property_type"]').addEventListener('change', toggleFurnishing);

        toggleFurnishing();
    });

    document.getElementById('add-place').addEventListener('click', function() {

        let wrapper = document.getElementById('nearby-wrapper');

        let div = document.createElement('div');
        div.classList.add('nearby-item', 'row', 'mb-2', 'align-items-center');

        div.innerHTML = `
        <div class="col-md-5">
            <input type="text" name="nearby_places[]" 
                   class="form-control" 
                   placeholder="Place Name">
        </div>

        <div class="col-md-4">
            <select name="nearby_types[]" class="form-control">
                <option value="">Select Type</option>
                <option value="metro">Metro</option>
                <option value="school">School</option>
                <option value="hospital">Hospital</option>
                <option value="mall">Mall</option>
                <option value="highway">Highway</option>
                <option value="market">Market</option>
            </select>
        </div>

        <div class="col-md-2">
            <button type="button" class="btn btn-danger remove-place">X</button>
        </div>
    `;

        wrapper.appendChild(div);
    });

    document.addEventListener('click', function(e) {

        if (e.target.classList.contains('remove-place')) {

            let wrapper = document.getElementById('nearby-wrapper');
            let items = wrapper.querySelectorAll('.nearby-item');

            if (items.length > 1) {
                e.target.closest('.nearby-item').remove();
            }
        }

    });
</script>

@endsection