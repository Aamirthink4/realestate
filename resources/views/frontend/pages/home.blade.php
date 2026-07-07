@extends('frontend.layouts.master')

@section('title', 'Find Your Dream Home')

@section('content')
   

    <!-- ============================ Hero Banner  Start================================== -->
    <div class="hero-banner vedio-banner">
        <div class="overlay"></div>

        <video playsinline="playsinline" autoplay="autoplay" muted="muted" loop="loop">
            <source src="{{ asset('frontend/img/banners.mp4') }}" type="video/mp4">
        </video>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <h1 class="big-header-capt mb-0 text-light">Search Your Next Home</h1>
                    <p class="text-center mb-4 text-light">Find new & featured property located in your local city.
                    </p>
                </div>
            </div>


            <form action="{{ route('frontend.properties.search') }}#property-scroll" method="GET">

                <section class="hero">

                    <div class="search-wrapper">
                        <div class="search-box">

                            <div class="fields">

                                <!-- Property Type -->
                                <div class="field">
                                    <i class="fa-solid fa-building"></i>
                                    <select name="property_type">
                                        <option value="">Property Type</option>
                                        <option value="Apartment">Apartment</option>
                                        <option value="Villas">Villas</option>
                                        <option value="Plot">Plot</option>
                                        <option value="Commercial">Commercial</option>
                                    </select>
                                </div>

                                <!-- BHK -->
                                <div class="field">
                                    <i class="fa-solid fa-bed"></i>
                                    <select name="bedrooms">
                                        <option value="">BHK</option>
                                        <option value="1">1 BHK</option>
                                        <option value="2">2 BHK</option>
                                        <option value="3">3 BHK</option>
                                        <option value="4">4+ BHK</option>
                                    </select>
                                </div>

                                <!-- Budget -->
                                <div class="field">
                                    <i class="fa-solid fa-indian-rupee-sign"></i>
                                    <select name="budget">
                                        <option value="">Budget</option>
                                        <option value="0-1000000">Under 10 Lakhs</option>
                                        <option value="1000000-2500000">10L – 25L</option>
                                        <option value="2500000-5000000">25L – 50L</option>
                                        <option value="5000000-10000000">50L – 1Cr</option>
                                        <option value="10000000-999999999">1Cr+</option>
                                    </select>
                                </div>

                                <!-- State -->
                                <div class="field">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <select name="state_id" id="state">
                                        <option value="">State</option>

                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}">
                                                {{ $state->state_name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <!-- City -->
                                <div class="field">
                                    <i class="fa-solid fa-map"></i>
                                    <select name="city_id" id="city">
                                        <option value="">City</option>
                                    </select>
                                </div>

                                <!-- Location / Area -->
                                <div class="field">
                                    <i class="fa-solid fa-location-crosshairs"></i>
                                    <select name="area_id" id="area">
                                        <option value="">Location</option>
                                    </select>
                                </div>

                                <!-- Address -->
                                <div class="field address-field" style="width:25%; position:relative;">
                                    <i class="fa-solid fa-map-pin"></i>

                                    <input type="text" name="address" id="address" placeholder="Enter Address">

                                    <div id="address-list" class="address-suggestions"></div>
                                </div>



                                <div class="field">
                                    <button class="btn-search">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        Search
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                </section>

            </form>
        </div>
    </div>


    <!-- ============================ Latest Property For Sale Start ================================== -->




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






    <!-- ============================ Property Location ================================== -->
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-8">
                    <div class="sec-heading center">
                        <h2>Explore By Location</h2>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                            ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center g-4">

                <!-- Single Location -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="grid-layout-with-sidebar.html" class="img-wrap style-2">
                        <div class="location_wrap_content visible">
                            <div class="location_wrap_content_first">
                                <h4>Grugram, Haryana</h4>
                                <ul>
                                    <li><span>12 Villas</span></li>
                                    <li><span>10 Apartments</span></li>
                                    <li><span>07 Offices</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="img-wrap-background"
                            style="background-image: url({{ asset('frontend/img/city-1.webp') }});">
                        </div>
                    </a>
                </div>

                <!-- Single Location -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="grid-layout-with-sidebar.html" class="img-wrap style-2">
                        <div class="location_wrap_content visible">
                            <div class="location_wrap_content_first">
                                <h4>Noida, Uttar Pradesh</h4>
                                <ul>
                                    <li><span>12 Villas</span></li>
                                    <li><span>10 Apartments</span></li>
                                    <li><span>07 Offices</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="img-wrap-background"
                            style="background-image: url({{ asset('frontend/img/city-2.webp') }});">
                        </div>
                    </a>
                </div>

                <!-- Single Location -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="grid-layout-with-sidebar.html" class="img-wrap style-2">
                        <div class="location_wrap_content visible">
                            <div class="location_wrap_content_first">
                                <h4>New Delhi, Delhi</h4>
                                <ul>
                                    <li><span>12 Villas</span></li>
                                    <li><span>10 Apartments</span></li>
                                    <li><span>07 Offices</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="img-wrap-background"
                            style="background-image: url({{ asset('frontend/img/city-3.webp') }});">
                        </div>
                    </a>
                </div>

                <!-- Single Location -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="grid-layout-with-sidebar.html" class="img-wrap style-2">
                        <div class="location_wrap_content visible">
                            <div class="location_wrap_content_first">
                                <h4>Pune, Maharashtra</h4>
                                <ul>
                                    <li><span>12 Villas</span></li>
                                    <li><span>10 Apartments</span></li>
                                    <li><span>07 Offices</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="img-wrap-background"
                            style="background-image: url({{ asset('frontend/img/city-4.webp') }});">
                        </div>
                    </a>
                </div>

                <!-- Single Location -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="grid-layout-with-sidebar.html" class="img-wrap style-2">
                        <div class="location_wrap_content visible">
                            <div class="location_wrap_content_first">
                                <h4>Mumbai, Maharashtra</h4>
                                <ul>
                                    <li><span>12 Villas</span></li>
                                    <li><span>10 Apartments</span></li>
                                    <li><span>07 Offices</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="img-wrap-background"
                            style="background-image: url({{ asset('frontend/img/city-5.webp') }});">
                        </div>
                    </a>
                </div>

                <!-- Single Location -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="grid-layout-with-sidebar.html" class="img-wrap style-2">
                        <div class="location_wrap_content visible">
                            <div class="location_wrap_content_first">
                                <h4>Bengaluru, karnataka</h4>
                                <ul>
                                    <li><span>12 Villas</span></li>
                                    <li><span>10 Apartments</span></li>
                                    <li><span>07 Offices</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="img-wrap-background"
                            style="background-image: url({{ asset('frontend/img/city-6.webp') }});">
                        </div>
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- ============================ Property Location End ================================== -->

    <!-- ============================ Smart Testimonials ================================== -->
    <section class="image-cover" style="background:#0f161a url({{ asset('frontend/img/pattern.html') }}) no-repeat;">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-8">
                    <div class="sec-heading center light">
                        <h2>Good Reviews By Clients</h2>

                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-8">
                    <div class="modern-testimonial">

                        @foreach ($testimonials as $testimonial)
                            <div class="single_items">
                                <div class="_smart_testimons">
                                    <div class="_smart_testimons_thumb">
                                        {{-- <img src="{{ asset('frontend/img/user-1.webp') }}" class="img-fluid" alt=""> --}}
                                        <img src="{{ asset('storage/' . $testimonial->image) }}" class="img-fluid"
                                            alt="">
                                        <span class="tes_quote"><i class="fa fa-quote-left"></i></span>
                                    </div>
                                    <div class="facts-detail">
                                        {!! $testimonial->description !!}
                                    </div>
                                    <div class="_smart_testimons_info">
                                        <h5>{{ $testimonial->name }}</h5>
                                        <div class="_ovr_posts"><span>{{ $testimonial->designation }}</span></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="bg-danger call_action_wrap-wrap">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="call_action_wrap">
                        <div class="call_action_wrap-head">
                            <h3>Do You Have Questions ?</h3>
                            <span>We'll help you to grow your career and growth.</span>
                        </div>
                        <a href="{{ route('frontend.contact') }}" class="btn btn-call_action_wrap">Contact Us Today</a>
                    </div>

                </div>
            </div>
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
