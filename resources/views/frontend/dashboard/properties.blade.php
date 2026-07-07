@extends('frontend.layouts.master')

@section('title', 'Find Your Dream Home')

@section('content')
{{-- BREADCRUMB --}}
<div class="page-title" 
     style="background:#f4f4f4 url({{ asset('frontend/img/bg.webp') }});"
     data-overlay="5">
    
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">

                    <div class="breadcrumbs-wrap position-relative z-1">
                        {{-- <ol class="breadcrumb">
                            
                        </ol> --}}
                        {{-- <h2 class="breadcrumb-title"></h2> --}}
                        <h2>Properties</h2>
                    </div>

            </div>
        </div>
    </div>

</div>
<section id="property-scroll">
    <div class="container">

        {{-- MAIN HEADING --}}
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10 text-center">
                <div class="sec-heading center mb-4">
                    <h2>Recent Listed Property</h2>
                    <p>Discover the latest properties listed for sale and rent.
                        Browse verified listings with detailed information, images, and pricing.</p>
                </div>
            </div>
        </div>

        @php
        $propertyTypes = [
        'apartment' => 'Apartments',
        'villa' => 'Villas',
        'commercial' => 'Commercial',
        'plot' => 'Plots',
        ];
        @endphp

        {{-- PROPERTY TYPE LOOP --}}
        @foreach ($propertyTypes as $typeKey => $typeLabel)
        @if (isset($properties[$typeKey]) && $properties[$typeKey]->count())
        <div class="row justify-content-center g-4">

            {{-- HEADING --}}
            <h4>{{ $typeLabel }}</h4>

            {{-- SLIDER --}}
            <div class="click mt-0">

                @foreach ($properties[$typeKey] as $property)
                <div class="">
                    <div class="property-listing property-2 h-100">

                        {{-- IMAGE --}}
                        <div class="listing-img-wrapper">
                            <div class="_exlio_125">
                                For {{ ucfirst($property->property_purpose) }}
                            </div>

                            <div class="list-img-slide">
                                @forelse(is_array($property->images) ? $property->images : [] as $img)
                                <div>
                                    <a href="{{ route('frontend.property.details', $property->slug) }}">
                                        <img src="{{ asset('storage/properties/' . $img) }}"
                                            class="img-fluid mx-auto" alt="{{ $property->title }}">
                                    </a>
                                </div>
                                @empty
                                <div>
                                    <img src="{{ asset('frontend/img/no-image.png') }}"
                                        class="img-fluid mx-auto">
                                </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- DETAILS --}}
                        <div class="listing-detail-wrapper">
                            <div class="listing-short-detail-wrap">

                                <div class="_card_list_flex mb-2">
                                    <div class="_card_flex_01">
                                        @if (!in_array($property->property_type, ['plot', 'commercial']))
                                        <span class="_list_blickes _netork">
                                            {{ $property->bedrooms }} Beds
                                        </span>
                                        @endif
                                        <span class="_list_blickes types">
                                            {{ ucfirst($property->property_type) }}
                                        </span>
                                    </div>
                                    <div class="_card_flex_last">
                                        <div class="prt_saveed_12lk">
                                            <label
                                                class="toggler toggler-danger shortlist-btn 
                                                                {{ in_array($property->id, $shortlistedIds ?? []) ? 'active' : '' }}"
                                                data-id="{{ $property->id }}"> {{-- ✅ MOVE HERE --}}

                                                <input type="checkbox" class="shortlist-checkbox d-none"
                                                    data-id="{{ $property->id }}"
                                                    {{ in_array($property->id, $shortlistedIds ?? []) ? 'checked' : '' }}>

                                                <i
                                                    class="fa-heart {{ in_array($property->id, $shortlistedIds ?? []) ? 'fa-solid text-danger' : 'fa-regular' }}"></i>

                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="_card_list_flex">
                                    <div class="_card_flex_01">
                                        <h4 class="listing-name verified">
                                            <a href="{{ route('frontend.property.details', $property->slug) }}"
                                                class="prt-link-detail">
                                                {{ $property->title }}
                                            </a>
                                        </h4>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- FEATURES --}}
                        <div class="price-features-wrapper">
                            <div class="list-fx-features">

                                @if (!in_array($property->property_type, ['plot', 'commercial']))
                                <div class="listing-card-info-icon">
                                    <div class="inc-fleat-icon">
                                        <img src="{{ asset('frontend/img/bed.svg') }}"
                                            width="15">
                                    </div>
                                    {{ $property->bedrooms }} Beds
                                </div>

                                <div class="listing-card-info-icon">
                                    <div class="inc-fleat-icon">
                                        <img src="{{ asset('frontend/img/bathtub.svg') }}"
                                            width="15">
                                    </div>
                                    {{ $property->bathrooms }} Bath
                                </div>
                                @endif

                                <div class="listing-card-info-icon">
                                    <div class="inc-fleat-icon">
                                        <img src="{{ asset('frontend/img/move.svg') }}" width="15">
                                    </div>
                                    {{ $property->area_size }} {{ $property->area_unit }}
                                </div>

                            </div>
                        </div>

                        {{-- FOOTER --}}
                        <div class="listing-detail-footer">
                            <div class="footer-first">
                                <h6 class="listing-card-info-price mb-0 p-0">
                                    ₹{{ number_format($property->price) }}
                                </h6>
                            </div>
                            <div class="footer-flex">
                                <a href="{{ route('frontend.property.details', $property->slug) }}"
                                    class="prt-view">
                                    View Detail
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach

            </div>
        </div>
        @endif
        @endforeach

        {{-- EXPLORE --}}
        <!-- <div class="row mt-5">
                                                    <div class="col-lg-12 text-center">
                                                        <a href="{{ route('frontend.properties.index') }}" class="btn btn-light-danger">
                                                            Explore More Properties
                                                        </a>
                                                    </div>
                                                </div> -->

    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).on('change', '.shortlist-checkbox', function() {

        let checkbox = $(this);
        let propertyId = checkbox.data('id');
        let label = checkbox.closest('label');
        let icon = label.find('i');

        $.ajax({
            url: "{{ route('shortlist.toggle') }}",
            type: "POST",
            data: {
                property_id: propertyId,
                _token: "{{ csrf_token() }}"
            },
            success: function(res) {

                if (res.status === 'added') {
                    icon.removeClass('fa-regular')
                        .addClass('fa-solid text-danger');
                } else {
                    icon.removeClass('fa-solid text-danger')
                        .addClass('fa-regular');
                }

            },
            error: function() {
                // rollback if failed
                checkbox.prop('checked', !checkbox.prop('checked'));
            }
        });

    });
</script>

<script>
    $(document).ready(function() {

        $('#address').keyup(function() {

            let query = $(this).val();

            let state_id = $('#state').val();
            let city_id = $('#city').val();
            let area_id = $('#area').val();

            if (query.length >= 2) {

                $.ajax({

                    url: "{{ route('frontend.get.address.suggestions') }}",
                    type: "GET",

                    data: {
                        query: query,
                        state_id: state_id,
                        city_id: city_id,
                        area_id: area_id
                    },

                    success: function(data) {

                        $('#address-list').empty();

                        $.each(data, function(key, value) {

                            $('#address-list').append(
                                '<div class="address-item">' + value.address +
                                '</div>'
                            );

                        });

                    }

                });

            }

        });

        $(document).on('click', '.address-item', function() {

            $('#address').val($(this).text());
            $('#address-list').empty();

        });

    });
    $(document).ready(function() {

        $('#state').change(function() {

            let state_id = $(this).val();

            if (state_id) {

                $.ajax({
                    url: '/get-cities/' + state_id,
                    type: 'GET',
                    success: function(data) {

                        $('#city').html('<option value="">City</option>');

                        $.each(data, function(key, value) {

                            $('#city').append('<option value="' + value.id + '">' +
                                value.city_name + '</option>');

                        });

                    }
                });

            }

        });


        $('#city').change(function() {

            let city_id = $(this).val();

            if (city_id) {

                $.ajax({
                    url: '/get-areas/' + city_id,
                    type: 'GET',
                    success: function(data) {

                        $('#area').html('<option value="">Location</option>');

                        $.each(data, function(key, value) {

                            $('#area').append('<option value="' + value.id + '">' +
                                value.area_name + '</option>');

                        });

                    }
                });

            }

        });

    });
</script>


<script>
    $('.click').slick({
        slidesToShow: 4,
        autoplay: true,
        arrows: true,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1
                }
            },
        ]
    });


    document.addEventListener('DOMContentLoaded', function() {

        const form = document.querySelector('form');

        if (form) {
            form.addEventListener('submit', function() {
                sessionStorage.setItem('scrollToProperty', 'yes');
            });
        }

        if (sessionStorage.getItem('scrollToProperty') === 'yes') {
            sessionStorage.removeItem('scrollToProperty');

            const target = document.getElementById('property-scroll');
            if (target) {
                setTimeout(function() {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }, 400); // slight delay so content render ho jaye
            }
        }

    });
    window.addEventListener('load', function() {
        if (window.location.hash === '#property-scroll') {
            slowScrollTo('#property-scroll', 2000); // 1500 = speed (ms)
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        let stateDropdown = document.getElementById('state');
        let cityDropdown = document.getElementById('location');
        let selectedCity = "{{ request('city_id') }}";

        function loadCities(stateId, selectedCity = null) {

            if (!stateId) return;

            fetch("{{ url('/get-cities') }}/" + stateId)
                .then(response => response.json())
                .then(data => {

                    cityDropdown.innerHTML = '<option value="">Select City</option>';

                    data.forEach(function(city) {

                        let isSelected = selectedCity == city.id ? 'selected' : '';

                        cityDropdown.innerHTML +=
                            `<option value="${city.id}" ${isSelected}>
                            ${city.city_name}
                        </option>`;
                    });

                });
        }

        // State change event
        stateDropdown.addEventListener('change', function() {
            loadCities(this.value);
        });

        // 🔥 IMPORTANT — Page load par bhi call karo
        if (stateDropdown.value) {
            loadCities(stateDropdown.value, selectedCity);
        }

    });
</script>

<style>
    .price-range-box {
        position: relative;
        height: 30px;
    }

    .price-range-box input[type=range] {
        position: absolute;
        width: 100%;
        pointer-events: none;
        -webkit-appearance: none;
        background: transparent;
    }

    .price-range-box input[type=range]::-webkit-slider-thumb {
        pointer-events: auto;
        -webkit-appearance: none;
        height: 16px;
        width: 16px;
        background: #dc3545;
        border-radius: 50%;
        cursor: pointer;
    }

    .price-range-box input[type=range]::-webkit-slider-runnable-track {
        height: 5px;
        background: #ddd;
        border-radius: 10px;
    }
</style>





@include('frontend.modals.auth')

@include('frontend.modals.contact-agent')


@endsection