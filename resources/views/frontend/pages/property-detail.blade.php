@extends('frontend.layouts.master')

@section('title', 'Find Your Dream Home')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        body {
            background: #f3f5f7;
            font-family: Arial;
        }

        /* HEADER */
        .top-header {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .price {
            font-size: 28px;
            font-weight: 700;
        }

        .subtitle {
            font-size: 18px;
            font-weight: 600;
        }

        .location {
            font-size: 14px;
            color: #777;
        }

        /* STICKY TABS */
        .sticky-tabs {
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #e5e5e5;
        }


        /* MAIN CONTENT */
        .main-wrapper {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
        }

        /* GALLERY */
        .mainSwiper {
            width: 100%;
            height: 420px;
            border-radius: 8px;
            overflow: hidden;
        }

        .mainSwiper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumbSwiper {
            margin-top: 10px;
            height: 90px;
        }

        .thumbSwiper .swiper-slide {
            opacity: 0.5;
            cursor: pointer;
        }

        .thumbSwiper .swiper-slide-thumb-active {
            opacity: 1;
            border: 2px solid #0d6efd;
            border-radius: 6px;
        }

        .thumbSwiper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        /* SUMMARY */
        .summary-box {
            padding-left: 30px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 20px;
        }

        .summary-item {
            font-size: 14px;
        }

        .summary-item strong {
            display: block;
            font-size: 13px;
            color: #888;
            margin-bottom: 4px;
        }

        /* SECTION */
        /* .content-section {
                  padding: 40px 0;
                  border-bottom: 1px solid #eee;
                 } */

        /* .content-section:last-child {
                  border: none;
                 } */

        h5 {
            font-weight: 600;
            margin-bottom: 20px;
        }

        .fullscreen-gallery {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            display: none;
            padding: 40px;
        }

        .fullscreen-gallery.active {
            display: block;
        }

        .fullSwiper {
            width: 100%;
            height: 70vh;
        }

        .fullSwiper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .fullThumbSwiper {
            margin-top: 20px;
            height: 100px;
        }

        .fullThumbSwiper .swiper-slide {
            opacity: 0.5;
            cursor: pointer;
        }

        .fullThumbSwiper .swiper-slide-thumb-active {
            opacity: 1;
            border: 2px solid #fff;
        }

        .fullThumbSwiper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .close-gallery {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 30px;
            color: #fff;
            cursor: pointer;
            z-index: 10000;
        }

        .price-big {
            font-size: 34px;
            font-weight: 700;
        }

        .title-big {
            font-size: 22px;
            font-weight: 600;
        }

        .property-header {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .span_content {
            font-size: 14px;
            font-weight: 600;
        }

        .carousel__CarouselContainer::-webkit-scrollbar {
            height: 6px;
        }

        .carousel__CarouselContainer::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }

        .feature-pill {
            display: flex;
            align-items: center;
            background: #f3f5f7;
            border: 1px solid #e0e0e0;
            border-radius: 25px;
            padding: 8px 14px;
            font-size: 14px;
            color: #555;
            transition: 0.3s ease;
        }

        .feature-pill:hover {
            background: #e9f2ff;
            border-color: #0d6efd;
            color: #0d6efd;
        }

        .similar-section {
            margin-top: 50px;
        }

        .similar-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .similar-scroll {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .similar-card {
            min-width: 260px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .similar-card:hover {
            transform: translateY(-5px);
        }

        .similar-img {
            position: relative;
            height: 160px;
            overflow: hidden;
        }

        .similar-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .verified-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #28a745;
            color: #fff;
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 4px;
        }

        .similar-body {
            padding: 15px;
        }

        .similar-price {
            font-weight: 700;
            font-size: 16px;
            color: #0d6efd;
        }

        .similar-location {
            font-size: 13px;
            color: #777;
        }

        .enquire-btn {
            display: block;
            text-align: center;
            padding: 10px;
            font-weight: 600;
            color: #0d6efd;
            border-top: 1px solid #eee;
            text-decoration: none;
        }

        .similarSwiper {
            padding: 10px 0 30px;
        }

        .similarSwiper .swiper-slide {
            width: auto;
        }

        .similarSwiper .swiper-wrapper {
            transition-timing-function: linear;
        }

        .custom-top-modal {
            margin-top: 60px;
        }

        .modal.fade .modal-dialog {
            transform: translateY(-20px);
            transition: all 0.3s ease;
        }
    </style>

    <div class="fullscreen-gallery" id="fullscreenGallery">

        <div class="close-gallery" onclick="closeGallery()">✕</div>

        @php
            $images = collect($property->images);
        @endphp

        @if ($images->count())

            <!-- FULL MAIN -->
            <div class="swiper fullSwiper">
                <div class="swiper-wrapper">
                    @foreach ($images as $img)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/properties/' . $img) }}">
                        </div>
                    @endforeach
                </div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>

            <!-- FULL THUMBS -->
            <div class="swiper fullThumbSwiper">
                <div class="swiper-wrapper">
                    @foreach ($images as $img)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/properties/' . $img) }}">
                        </div>
                    @endforeach
                </div>
            </div>

        @endif

    </div>


    <div class="container my-4">

        <div class="property-header bg-white p-4 rounded mb-3">

            <div class="d-flex justify-content-between align-items-start flex-wrap">

                <!-- LEFT SIDE -->
                <div>

                    <div class="d-flex align-items-end gap-3 flex-wrap">

                        <div>
                            <div class="price-big">
                                ₹{{ number_format($property->price) }}
                            </div>

                            @if ($property->property_purpose === 'rent')
                                <div class="text-muted small">Per Month</div>
                            @endif
                        </div>

                        <div class="vr d-none d-md-block"></div>

                        <div>
                            <div class="title-big"> {{ $property->bedrooms }} BHK
                                {{ $property->bathrooms }} Baths
                            </div>
                            <div class="text-muted">{{ ucfirst($property->property_type) }}
                                for {{ ucfirst($property->property_purpose) }}</div>
                            <div class="text-muted small">in
                                {{ $property->address }},
                                {{ $property->area?->area_name }},
                                {{ $property->city?->city_name }},
                                {{ $property->state?->state_name }}
                            </div>
                        </div>
                    </div>

                    <!-- TAGS -->
                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <span class="badge bg-success-subtle text-success border">
                            RERA STATUS ✔
                        </span>

                        <!-- <span class="badge bg-light text-muted border">
                       NOT AVAILABLE
                      </span> -->
                    </div>
                </div>

                <!-- <div class="text-end mt-3 mt-md-0">
                    <button class="btn btn-primary px-4 mb-2">
                     Contact Owner
                    </button>
                    <div>
                      <button class="btn btn-outline-primary px-4">
                       ♡ Shortlist
                      </button>
                     </div>
                   </div> -->
            </div>
        </div>

        <div class="sticky-tabs">
            <ul class="nav nav-tabs container" id="scrollTabs">
                <li class="nav-item"><a class="nav-link active" href="#overview">Overview</a></li>
                <li class="nav-item"><a class="nav-link" href="#society">Society</a></li>
                <li class="nav-item"><a class="nav-link" href="#dealer">Dealer Details</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li> -->
            </ul>
        </div>

        <div class="main-wrapper">

            <div id="overview">
                <div class="row">

                    <div class="col-lg-7">

                        @php
                            $images = collect($property->images);
                        @endphp

                        @if ($images->count())

                            <!-- MAIN SLIDER -->
                            <div class="swiper mainSwiper">
                                <div class="swiper-wrapper">

                                    @foreach ($images as $img)
                                        <div class="swiper-slide">
                                            <img src="{{ asset('storage/properties/' . $img) }}" class="img-fluid rounded">
                                        </div>
                                    @endforeach

                                </div>

                                <div class="swiper-pagination"></div>
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            </div>

                            <!-- THUMBNAILS -->
                            <div class="swiper thumbSwiper mt-3">
                                <div class="swiper-wrapper">

                                    @foreach ($images as $img)
                                        <div class="swiper-slide">
                                            <img src="{{ asset('storage/properties/' . $img) }}" class="img-fluid rounded">
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        @else
                            <!-- Fallback if no images -->
                            <img src="{{ asset('frontend/img/no-image.png') }}" class="img-fluid rounded">

                        @endif

                    </div>


                    <!-- RIGHT PROPERTY SUMMARY -->
                    <div class="col-lg-5">
                        <div class="summary-box">

                            <!-- PROPERTY SUMMARY CARD -->
                            <div class="p-4 bg-light rounded mb-4">

                                <h5 class="fw-semibold mb-4">Property Summary</h5>

                                <div class="row g-4">
                                    @if ($property->property_type != 'plot')
                                        <div class="col-6">
                                            <div class="summary-item">
                                                <span>Configrations</span>
                                                <div class="span_content"> {{ $property->bedrooms }} Bedrooms,
                                                    {{ $property->bathrooms }} Bathrooms, {{ $property->balconies }}
                                                    Balconies, {{ $property->kitchens }} Kitchens </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="col-6">
                                        <div class="summary-item">
                                            <span>Area</span>
                                            <div class="span_content"> {{ $property->area_size }}
                                                {{ $property->area_unit }} </div>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="summary-item">
                                            <span>
                                                @if ($property->property_purpose == 'rent' && $property->property_type != 'plot')
                                                    Rent
                                                @else
                                                    Price
                                                @endif
                                            </span>
                                            <div class="span_content">
                                                ₹{{ number_format($property->price) }}
                                            </div>
                                        </div>
                                    </div>

                                    @if ($property->property_type != 'plot')
                                        <div class="col-6">
                                            <div class="summary-item">
                                                <span>Furnishing</span>
                                                <div class="span_content">
                                                    {{ $property->furnishing ?? 'Not Mentioned' }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="col-6">
                                        <div class="summary-item">
                                            <span>Available For</span>
                                            <div class="span_content">{{ $property->available_for ?? 'All' }}</div>
                                        </div>
                                    </div>

                                    @if ($property->property_purpose == 'rent')
                                        <div class="col-6">
                                            <div class="summary-item">
                                                <span>Available From</span>
                                                <div class="span_content">
                                                    {{ $property->available_from ?? 'Immediate' }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="col-6">
                                        <div class="summary-item">
                                            <span>Posted On</span>
                                            <div class="span_content">
                                                {{ \Carbon\Carbon::parse($property->created_at)->format('M d, Y') }}</div>
                                        </div>
                                    </div>

                                </div>

                            </div>


                            <!-- CONTACT DEALER CARD -->
                            <!-- <div class="p-4 bg-white rounded shadow-sm border">

                       <h6 class="fw-semibold mb-3">Contact Dealer</h6>

                       <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                         <div style="width:50px;height:50px;background:#e9ecef;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:600;">
                          AR
                         </div>
                        </div>
                        <div>
                         <div class="fw-semibold">ABC Real Estate</div>
                         <small class="text-muted">Operating Since 2015</small>
                        </div>
                       </div>

                       <button class="btn btn-primary w-100 mb-2">
                        📞 View Phone Number
                       </button>

                       <button class="btn btn-outline-primary w-100">
                        ✉ Send Message
                       </button>

                      </div> -->

                        </div>
                    </div>

                </div>
            </div>

            <div id="places_nearby" class="content-section" style="margin-top:30px; margin-bottom:30px;">
                <div class="NearByLocation__container"
                    style="display:flex; flex-direction:column; border:1px solid #ddd; border-radius:8px; padding:15px; background:#fff;">

                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:15px;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <img src="https://static.99acres.com/universalapp/img/landmarkGroup.png"
                                class="NearByLocation__iconWrap" style="width:40px; height:40px;">

                            <div style="display:flex; flex-direction:column;">
                                <div class="NearByLocation__nearBy" style="font-weight:600; font-size:18px;">
                                    Places Nearby
                                </div>
                                <div style="font-size:14px; color:#555; margin-top:3px;">
                                    {{ ucfirst($property->area?->area_name) }}, {{ ucfirst($property->city?->city_name) }}
                                </div>
                            </div>
                        </div>

                        <!-- <div>
                      <a href="#" class="hyperlinks_small" style="text-decoration:underline; color:#007bff;">
                       View All ({{ $property->nearbyPlaces->count() }})
                      </a>
                     </div> -->
                    </div>

                    <!-- HORIZONTAL SCROLL OF PLACES -->
                    <div class="carousel__CarouselContainer"
                        style="overflow-x:auto; white-space:nowrap; padding-bottom:10px;">
                        @foreach ($property->nearbyPlaces as $place)
                            <div class="NearByLocation__tagWrap"
                                style="display:inline-block; background:#f3f5f7; border-radius:20px; padding:8px 12px; margin-right:10px; min-width:200px; vertical-align:top;">
                                <i class="{{ match ($place->place_type) {
                                    'metro' => 'fas fa-subway',
                                    'school' => 'fas fa-school',
                                    'hospital' => 'fas fa-hospital',
                                    'mall' => 'fas fa-store',
                                    'highway' => 'fas fa-road',
                                    'market' => 'fas fa-shop',
                                    default => 'fas fa-map-marker-alt',
                                } }}"
                                    style="margin-right:8px; color:#007bff;"></i>
                                <span class="NearByLocation__infoText">{{ $place->place_name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div id="society" class="content-section" style="margin-top:30px; margin-bottom:30px;">
                <div class="SocietyAmenities__container"
                    style="border:1px solid #ddd; border-radius:8px; padding:15px; background:#fff;">

                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        <div style="font-weight:600; font-size:18px;">About Property</div>
                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:10px;">
                        <div
                            style="display:flex; align-items:center; background:#f3f5f7; border:1px solid #ddd; 
                        border-radius:20px; padding:6px 12px; font-size:14px; color:#555;">
                            <p> {!! $property->description !!}</p>
                        </div>
                    </div>
                </div>
            </div>


            <div id="society" class="content-section" style="margin-top:30px; margin-bottom:30px;">

                @php
                    $isPlot = $property->property_type === 'plot';
                    $isCommercial = $property->property_type === 'commercial';
                @endphp

                <div class="SocietyAmenities__container"
                    style="border:1px solid #ddd; border-radius:10px; padding:20px; background:#fff;">

                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:15px;">
                        <div style="font-weight:600; font-size:18px;">Advance Features</div>
                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:10px;">

                        {{-- Bedrooms --}}
                        @if (!$isPlot && $property->bedrooms)
                            <div class="feature-pill">
                                <i class="fa fa-bed me-1"></i>
                                {{ $property->bedrooms }} Bedrooms
                            </div>
                        @endif

                        {{-- Bathrooms --}}
                        @if (!$isPlot && $property->bathrooms)
                            <div class="feature-pill">
                                <i class="fa fa-bath me-1"></i>
                                {{ $property->bathrooms }} Bathrooms
                            </div>
                        @endif

                        {{-- Parking --}}
                        @if (!$isPlot && $property->parking)
                            <div class="feature-pill">
                                <i class="fa fa-car me-1"></i>
                                {{ $property->parking }} Parking
                            </div>
                        @endif

                        {{-- Area --}}
                        @if ($property->area_size)
                            <div class="feature-pill">
                                <i class="fa fa-expand-arrows-alt me-1"></i>
                                {{ $property->area_size }} {{ $property->area_unit ?? 'sqft' }}
                            </div>
                        @endif

                        {{-- Static Features --}}
                        <div class="feature-pill"><i class="fa fa-briefcase-medical me-1"></i>Free Medical</div>
                        <div class="feature-pill"><i class="fa fa-fire me-1"></i>Fireplace</div>
                        <div class="feature-pill"><i class="fa fa-layer-group me-1"></i>Residential</div>
                        <div class="feature-pill"><i class="fa fa-tv me-1"></i>TV Cable</div>
                        <div class="feature-pill"><i class="fa fa-spa me-1"></i>Free Spa</div>

                    </div>
                </div>
            </div>


            <div id="society" class="content-section" style="margin-top:30px; margin-bottom:30px;">
                <div class="SocietyAmenities__container"
                    style="border:1px solid #ddd; border-radius:8px; padding:15px; background:#fff;">

                    <!-- HEADER WITH ICON + TITLE -->
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" style="width:40px; height:40px;">
                        <!-- example icon, you can change -->
                        <div style="font-weight:600; font-size:18px;">Society Amenities</div>
                    </div>

                    <!-- LIST OF AMENITIES -->
                    <div style="display:flex; flex-wrap:wrap; gap:10px;">
                        @php
                            $amenities = ['Lift', 'Gym', 'Security', 'Club House', 'Power Backup'];
                        @endphp

                        @foreach ($amenities as $amenity)
                            <div
                                style="display:flex; align-items:center; background:#f3f5f7; border:1px solid #ddd; 
                        border-radius:20px; padding:6px 12px; font-size:14px; color:#555;">
                                <i class="fas fa-check" style="margin-right:6px; color:#0d6efd;"></i>
                                {{ $amenity }}
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

            <!-- DEALER -->
            <div id="dealer" class="content-section" style="margin-top:40px;">

                <div class="row">

                    <!-- LEFT SIDE : DEALER DETAILS -->
                    <div class="col-lg-5">

                        <div class="bg-white border rounded p-4 h-100">

                            <h5 class="fw-semibold mb-4">Owner Details</h5>

                            @if ($property->user)
                                <div class="d-flex align-items-start gap-3 mb-3">

                                    <!-- Profile Image -->
                                    <div>
                                        <div
                                            style="width:80px;height:80px;border-radius:6px;
                            background:#e9ecef;display:flex;align-items:center;
                            justify-content:center;font-size:26px;font-weight:600;">
                                            {{ strtoupper(substr($property->user->name, 0, 1)) }}
                                        </div>
                                    </div>

                                    <!-- Dealer Info -->
                                    <div>
                                        <div class="fw-semibold" style="font-size:18px;">
                                            {{ $property->user->name }}
                                        </div>

                                        <div class="text-muted small">
                                            Real Estate Dealer
                                        </div>

                                        <div class="mt-2">
                                            <span class="badge bg-success-subtle text-success border">
                                                RERA REGISTERED
                                            </span>
                                        </div>
                                    </div>

                                </div>

                                <!-- View Phone Button -->
                                <!-- <button class="btn btn-success w-100 mb-3"
                       onclick="document.getElementById('dealerPhone').classList.remove('d-none')">
                       View Phone Number
                      </button>

                      <div id="dealerPhone" class="text-center fw-semibold d-none">
                       📞 {{ $property->user->phone }}
                      </div> -->

                                <button class="btn btn-success w-100" data-bs-toggle="modal"
                                    data-bs-target="#advertiserModal">
                                    View Phone Number
                                </button>

                                <hr>

                                @php
                                    $cityName = '';
                                    $localityName = '';
                                    if (!empty($property->seller_city)) {
                                        $cityName = $property->seller_city;
                                        $localityName = $property->seller_locality;
                                    } elseif (!empty($property->city)) {
                                        $cityName = $property->city->name ?? '';
                                        $localityName = $property->area->name ?? '';
                                    }
                                @endphp

                                <div class="small text-muted">
                                    <strong>Operating Since:</strong>
                                    {{ optional($property->user)->created_at
                                        ? \Carbon\Carbon::parse($property->user->created_at)->format('Y')
                                        : 'N/A' }}
                                    <br>
                                    <strong>Address:</strong> {{ $property->address ?? 'N/A' }} <br>

                                    <strong>City:</strong> {{ $cityName ?: 'N/A' }} <br>

                                    <strong>Locality:</strong> {{ $localityName ?: 'N/A' }}
                                </div>
                            @else
                                <p>Dealer information not available.</p>
                            @endif

                        </div>
                    </div>


                    <div class="col-lg-7">
                        <div class="bg-white border rounded p-4">
                            <h5 class="fw-semibold mb-4">Send enquiry to Dealer</h5>

                            <form id="propertyInquiryForm">
                                @csrf

                                <input type="hidden" name="property_id" value="{{ $property->id }}">
                                <input type="hidden" name="seller_id" value="{{ $property->user_id }}">

                                <!-- You are -->
                                <div class="mb-3">
                                    <label class="fw-semibold small mb-2 d-block">You are</label>
                                    <div class="d-flex gap-4">
                                        <div>
                                            <input type="radio" name="user_type" value="individual" checked>
                                            Individual
                                        </div>
                                        <div>
                                            <input type="radio" name="user_type" value="dealer">
                                            Dealer
                                        </div>
                                    </div>
                                </div>

                                <!-- Reason -->
                                <div class="mb-3">
                                    <label class="fw-semibold small mb-2 d-block">Your reason to buy is</label>
                                    <div class="d-flex gap-4">
                                        <div>
                                            <input type="radio" name="reason" value="investment" checked>
                                            Investment
                                        </div>
                                        <div>
                                            <input type="radio" name="reason" value="self_use">
                                            Self Use
                                        </div>
                                    </div>
                                </div>

                                <!-- Name -->
                                <div class="mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name">
                                    <small class="text-danger error-name"></small>
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Email Address">
                                    <small class="text-danger error-email"></small>
                                </div>

                                <!-- Phone -->
                                <div class="mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text">+91</span>
                                        <input type="text" name="phone" class="form-control"
                                            placeholder="Enter Mobile Number">
                                    </div>
                                    <small class="text-danger error-phone"></small>
                                </div>

                                <!-- Message -->
                                <div class="mb-3">
                                    <textarea name="message" rows="4" class="form-control" placeholder="I am interested in this Property."></textarea>
                                    <small class="text-danger error-message"></small>
                                </div>

                                <!-- Terms -->
                                <div class="mb-3 form-check">
                                    <input class="form-check-input" type="checkbox" required>
                                    <label class="form-check-label small">
                                        I agree to the Terms & Conditions
                                    </label>
                                </div>

                                <!-- SEND OTP BUTTON -->
                                <button type="submit" class="btn btn-primary w-100 fw-semibold" id="btn_submit">
                                    <span class="btn-text">Send Email & SMS</span>
                                    <span class="spinner-border spinner-border-sm d-none"></span>
                                </button>

                                <!-- ================= OTP SECTION ================= -->

                                <div id="otpInfoBox" class="alert alert-info d-none mb-3"></div>

                                <div id="otpSection" class="mt-4 d-none">

                                    <label class="fw-semibold mb-2">Enter OTP</label>

                                    <input type="text" id="otpInput" class="form-control mb-2"
                                        placeholder="Enter 6 digit OTP">

                                    <small class="text-danger otp-error"></small>
                                    <small class="text-success otp-success"></small>

                                    <button type="button" id="verifyOtpBtn" class="btn btn-success w-100 mt-2">
                                        Verify & Submit
                                    </button>

                                    <button type="button" id="resendOtpBtn" class="btn btn-link w-100 mt-2 d-none">
                                        Resend OTP
                                    </button>

                                    <div id="limitErrorBox" class="alert alert-danger mt-2 d-none"></div>


                                </div>

                            </form>

                            <div id="inquirySuccess" class="alert alert-success mt-2 d-none">
                                Enquiry submitted successfully!
                            </div>
                        </div>
                    </div>


                </div>
            </div>



            <div class="similar-section">
                <div class="similar-title">Similar Properties</div>
                <div class="swiper similarSwiper">
                    <div class="swiper-wrapper">
                        @forelse($similarProperties as $item)
                            <div class="swiper-slide">
                                <div class="similar-card">
                                    <div class="similar-img">
                                        <a href="{{ route('frontend.property.details', $item->slug) }}">
                                            @php
                                                $images = is_array($item->images) ? $item->images : [];
                                            @endphp

                                            <img
                                                src="{{ !empty($images) ? asset('storage/properties/' . $images[0]) : asset('frontend/img/no-image.png') }}">
                                        </a>
                                        <div class="verified-badge">Verified</div>
                                    </div>

                                    <div class="similar-body">
                                        <div class="similar-price">
                                            ₹ {{ number_format($item->price) }}
                                            @if ($item->bedrooms)
                                                , {{ $item->bedrooms }} BHK
                                            @endif
                                        </div>

                                        <div class="similar-location mt-2">
                                            {{ $item->area?->area_name }},
                                            {{ $item->city?->city_name }}
                                        </div>
                                    </div>

                                    <!-- <a href="{{ route('frontend.property.details', $item->slug) }}" class="enquire-btn">
                        Enquire Now
                       </a> -->
                                </div>
                            </div>
                        @empty
                            <p>No similar properties</p>
                        @endforelse
                    </div>

                    <!-- <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div> -->
                </div>


            </div>


            <!-- REVIEWS -->
            <!-- <div id="reviews" class="content-section mt-4">
                   <h5>Society Reviews</h5>
                   <p>No reviews yet.</p>
                  </div> -->

        </div>
    </div>

    <div class="modal fade" id="advertiserModal" tabindex="-1" data-bs-backdrop="true" data-bs-keyboard="true">
        <div class="modal-dialog modal-lg mt-5">
            <div class="modal-content border-0 rounded-3 overflow-hidden">

                <!-- TOP STRIP -->
                <div class="bg-dark text-white p-3 position-relative">

                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="small text-uppercase opacity-75">Posted By Owner:</div>
                            <div class="fw-semibold">
                                @if (isset($property->user->phone))
                                    +91
                                    {{ substr($property->user->phone, 0, 2) }}****{{ substr($property->user->phone, -3) }}**
                                @else
                                    Phone not available
                                @endif
                            </div>
                            <div class="small opacity-75">
                                @if (isset($property->user->name))
                                    {{ $property->user->name }}
                                @else
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <div class="small opacity-75">Posted On</div>
                            <div class="fw-semibold">
                                {{ $property->created_at->format('M d, Y') }}
                            </div>
                            <div class="fw-semibold">
                                ₹{{ number_format($property->price) }}
                            </div>
                            <div class="small opacity-75">
                                {{ $property->title }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BODY -->
                <div class="bg-white p-4">
                    <div id="leadSuccessMsg" class="alert alert-success d-none text-center fw-semibold">
                        Lead successfully added ✔
                    </div>
                    <p class="fw-semibold mb-4">
                        Please fill in your details to be shared with this advertiser only.
                    </p>

                    <div class="row">

                        <!-- LEFT SIDE -->
                        <div class="col-md-6">
                            <h6 class="text-uppercase small fw-bold mb-3">
                                Basic Information
                            </h6>

                            <div class="mb-3">
                                <label class="form-label small">
                                    Are you a property dealer?
                                </label><br>
                                <input type="radio" name="dealer"> Yes
                                <input type="radio" name="dealer" class="ms-3"> No
                            </div>

                            <div class="mb-3">
                                <input type="text" name="name" id="leadName" class="form-control"
                                    placeholder="Enter Name">
                                <small class="text-danger error-name"></small>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text">+91</span>
                                    <input type="tel" name="phone" id="leadPhone" class="form-control"
                                        placeholder="Enter Phone">
                                </div>
                                <small class="text-danger error-phone"></small>
                            </div>

                            <div class="mb-3">
                                <input type="email" name="email" id="leadEmail" class="form-control"
                                    placeholder="Enter Email Address">
                                <small class="text-danger error-email"></small>
                            </div>

                        </div>



                        <!-- RIGHT SIDE -->
                        <div class="col-md-6">
                            <h6 class="text-uppercase small fw-bold mb-3">
                                Optional Information
                            </h6>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox">
                                <label class="form-check-label small">
                                    I am interested in site visits.
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                <label class="form-check-label small">
                                    I agree to Terms & Conditions and Privacy Policy
                                </label>
                            </div>

                            <input type="hidden" id="propertyId" value="{{ $property->id }}">

                            {{-- <button type="button" class="btn btn-primary w-100 fw-semibold" id="viewAdvertiserBtn">
                                View Advertiser Details
                            </button> --}}
                            <button type="button" class="btn btn-primary w-100 fw-semibold" id="viewAdvertiserBtn">
                                <span id="btnText">View Advertiser Details</span>
                                <span id="btnLoader" class="spinner-border spinner-border-sm d-none"
                                    role="status"></span>
                            </button>

                            <div id="leadotpSection" class="mt-3 d-none">
                                <div class="alert alert-info py-2 text-center small mb-3">
                                    OTP has been sent to your email ID.
                                </div>
                                <div class="mb-3">
                                    <input type="text" id="leadOtp" class="form-control text-center" maxlength="6"
                                        placeholder="Enter 6 Digit OTP" disabled>
                                    <small class="text-danger error-otp"></small>
                                </div>

                                <button type="button" class="btn btn-success w-100" id="leadVerifyOtpBtn" disabled>
                                    Verify OTP
                                </button>

                            </div>

                        </div>

                    </div>

                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Fix modal backdrop issue
            document.addEventListener('hidden.bs.modal', function() {
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            });

            /* =====================================
               STEP 1: SEND OTP
            ===================================== */
            $('#viewAdvertiserBtn').on('click', function() {

                $('.text-danger').text('');

                let name = $('#leadName').val().trim();
                let phone = $('#leadPhone').val().trim();
                let email = $('#leadEmail').val().trim();

                let valid = true;

                if (name === '') {
                    $('.error-name').text('Name is required');
                    valid = false;
                }

                if (!/^[6-9]\d{9}$/.test(phone)) {
                    $('.error-phone').text('Enter valid 10 digit mobile number');
                    valid = false;
                }

                if (email === '' || !/^\S+@\S+\.\S+$/.test(email)) {
                    $('.error-email').text('Enter valid email');
                    valid = false;
                }

                if (!valid) return;

                // 🔥 START BUTTON LOADER
                $('#btnText').addClass('d-none');
                $('#btnLoader').removeClass('d-none');
                $('#viewAdvertiserBtn').prop('disabled', true);

                $.post("{{ route('owner_otp.send') }}", {
                        phone: phone,
                        email: email,
                        _token: "{{ csrf_token() }}"
                    })
                    .done(function(res) {

                        // STOP LOADER
                        $('#btnText').removeClass('d-none');
                        $('#btnLoader').addClass('d-none');
                        $('#viewAdvertiserBtn').prop('disabled', false);

                        if (res.status) {

                            // Hide main button
                            $('#viewAdvertiserBtn').addClass('d-none');

                            // Show OTP section
                            $('#leadotpSection').removeClass('d-none');

                            // Enable OTP input
                            $('#leadOtp').prop('disabled', false).focus();
                            $('#leadVerifyOtpBtn').prop('disabled', false);

                        } else {
                            alert('Failed to send OTP');
                        }

                    })
                    .fail(function() {

                        // STOP LOADER ON ERROR
                        $('#btnText').removeClass('d-none');
                        $('#btnLoader').addClass('d-none');
                        $('#viewAdvertiserBtn').prop('disabled', false);

                        alert('Something went wrong. Please try again.');
                    });

            });

            /* =====================================
               STEP 2: VERIFY OTP
            ===================================== */
            $('#leadVerifyOtpBtn').on('click', function() {

                $('.error-otp').text('');

                let enteredOtp = $('#leadOtp').val().trim();
                let phone = $('#leadPhone').val().trim();
                let email = $('#leadEmail').val().trim();
                let name = $('#leadName').val().trim();
                let propertyId = $('#propertyId').val();

                if (enteredOtp.length !== 6) {
                    $('.error-otp').text('Enter 6 digit OTP');
                    return;
                }

                // 🔥 OPTIONAL: Loader on Verify Button
                $('#leadVerifyOtpBtn').prop('disabled', true).text('Verifying...');

                $.post("{{ route('owner_otp.verify') }}", {
                        phone: phone,
                        email: email,
                        otp: enteredOtp,
                        property_id: propertyId,
                        name: name,
                        _token: "{{ csrf_token() }}"
                    })
                    .done(function(res) {

                        $('#leadVerifyOtpBtn').prop('disabled', false).text('Verify OTP');

                        if (res.status) {

                            $('#leadSuccessMsg')
                                .text('Owner details send to your mail✔')
                                .removeClass('d-none');

                            setTimeout(function() {
                                const modalEl = document.getElementById('advertiserModal');
                                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                                modal.hide();
                            }, 3000);

                        } else {
                            $('.error-otp').text(res.message);
                        }

                    })
                    .fail(function() {
                        $('#leadVerifyOtpBtn').prop('disabled', false).text('Verify OTP');
                        alert('OTP verification failed');
                    });

            });

        });
    </script>

    <script>
        var modalEl = document.getElementById('advertiserModal');
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.hide();

        $(document).ready(function() {
            $('#verifyOtpBtn').prop('disabled', false);
            $('#resendOtpBtn').prop('disabled', false);
            $('form').find('button[type="submit"]').prop('disabled', false);

            function maskEmail(email) {
                let parts = email.split("@");
                let name = parts[0];
                let domain = parts[1];

                if (name.length > 2) {
                    name = name.substring(0, 2) + "****";
                }

                return name + "@" + domain;
            }

            let form = $('#propertyInquiryForm');
            let resendInterval = null;

            form.on('submit', function(e) {
                e.preventDefault();
                clearErrors();

                let phone = form.find('input[name="phone"]').val();
                let email = form.find('input[name="email"]').val();
                let maskedEmail = maskEmail(email);
                // UI
                form.find('.spinner-border').removeClass('d-none');
                form.find('.btn-text').text('Sending OTP...');
                form.find('#btn_submit').prop('disabled', true);

                $.post("{{ route('otp.send') }}", {
                        phone: phone,
                        email: email,
                        _token: "{{ csrf_token() }}"
                    })
                    .done(function() {
                        $('#otpSection').removeClass('d-none');
                        $('#resendOtpBtn').addClass('d-none');
                        $('#btn_submit').addClass('d-none');
                        $('#otpInput').val('');
                        $('#otpInfoBox')
                            .removeClass('d-none alert-danger')
                            .addClass('alert-info')
                            .html(`
                <strong>📩 OTP Sent Successfully!</strong><br>
                        A 6-digit verification code has been sent to 
                        <b>${maskedEmail}</b>.<br>
                Please check your inbox (or spam folder) and enter the OTP below to continue.
            `);
                        startResendTimer();
                    })
                    .fail(function() {
                        alert('OTP send failed. Try again.');
                        $('#btn_submit').prop('disabled', false);
                    })
                    .always(function() {
                        form.find('.spinner-border').addClass('d-none');
                        // form.find('.btn-text').text('Send Inquiry');
                    });
            });

            /* ===============================
               STEP 2: VERIFY OTP
            =============================== */
            $('#verifyOtpBtn').on('click', function() {

                let btn = $(this);

                btn.prop('disabled', true).text('Verifying...');

                let otp = $('#otpInput').val();
                let phone = form.find('input[name="phone"]').val();

                $('.otp-error').text('');
                $('.otp-success').text('');

                if (otp.length !== 6) {
                    $('.otp-error').text('Enter 6 digit OTP');
                    btn.prop('disabled', false).text('Verify & Submit');
                    return;
                }

                $.post("{{ route('otp.verify') }}", {
                        phone: phone,
                        otp: otp,
                        _token: "{{ csrf_token() }}"
                    })
                    .done(function(res) {
                        if (res.status) {
                            submitFinalInquiry();
                            $('#otpInfoBox').addClass('d-none').html('');
                        } else {
                            $('.otp-error').text(res.message);
                            $('#resendOtpBtn').removeClass('d-none');
                            btn.prop('disabled', false).text('Verify & Submit');
                        }
                    })
                    .fail(function() {
                        $('.otp-error').text('OTP verification failed');
                        btn.prop('disabled', false).text('Verify & Submit');
                    });
            });

            /* ===============================
               STEP 3: RESEND OTP
            =============================== */
            $('#resendOtpBtn').on('click', function() {

                let phone = form.find('input[name="phone"]').val();

                $(this).prop('disabled', true).text('Sending...');
                $('.otp-error').text('');
                $('.otp-success').text('');

                $.post("{{ route('otp.resend') }}", {
                        phone: phone,
                        _token: "{{ csrf_token() }}"
                    })
                    .done(function(res) {
                        if (res.status) {
                            $('.otp-success').text('New OTP sent');
                            $('#otpInput').val('');
                            startResendTimer();
                        } else {
                            $('.otp-error').text(res.message);
                        }
                    })
                    .always(() => {
                        $('#resendOtpBtn').prop('disabled', false);
                    });
            });

            /* ===============================
               STEP 4: FINAL INQUIRY SUBMIT
            =============================== */
            function submitFinalInquiry() {

                $.post("{{ route('property.inquiry.store') }}", form.serialize())
                    .done(function() {

                        form[0].reset();
                        $('#btn_submit')
                            .prop('disabled', false)
                            .removeClass('d-none');

                        $('#btn_submit .spinner-border')
                            .addClass('d-none');

                        $('#btn_submit .btn-text')
                            .text('Send Email & SMS');

                        $('#verifyOtpBtn')
                            .prop('disabled', false)
                            .text('Verify & Submit');

                        $('#otpSection').addClass('d-none');
                        $('#inquirySuccess').removeClass('d-none');

                        setTimeout(() => {
                            $('#inquirySuccess').addClass('d-none');
                        }, 2000);
                    })
                    .fail(function(xhr) {

                        if (xhr.status === 403) {

                            let response = xhr.responseJSON;

                            if (response && response.limit_reached) {

                                $('#limitErrorBox')
                                    .removeClass('d-none')
                                    .text(response.message);

                                $('#verifyOtpBtn').prop('disabled', true);
                                $('#resendOtpBtn').prop('disabled', true);
                                form.find('button[type="submit"]').prop('disabled', true);

                                // 🔥 Immediate redirect after 2 sec
                                setTimeout(function() {
                                    window.location.href = response.redirect_url;
                                }, 2000);

                                return;
                            }
                        }

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                            $('#verifyOtpBtn')
                                .prop('disabled', false)
                                .text('Verify & Submit');

                            return;
                        } else {
                            alert('Something went wrong!');
                        }
                    });
            }

            /* ===============================
               RESEND TIMER (60 SEC)
            =============================== */
            function startResendTimer() {

                let timer = 60;
                $('#resendOtpBtn').addClass('d-none').prop('disabled', true);

                if (resendInterval) {
                    clearInterval(resendInterval);
                }

                resendInterval = setInterval(() => {

                    $('#resendOtpBtn')
                        .removeClass('d-none')
                        .text(`Resend in ${timer--}s`);

                    if (timer < 0) {
                        clearInterval(resendInterval);
                        $('#resendOtpBtn')
                            .text('Resend OTP')
                            .prop('disabled', false);
                    }

                }, 1000);
            }

            /* ===============================
               CLEAR ERRORS
            =============================== */
            function clearErrors() {
                $('.error-name, .error-email, .error-phone, .error-message').text('');
                $('.otp-error').text('');
                $('.otp-success').text('');
            }

            /* ===============================
               MODAL RESET ON CLOSE
            =============================== */
        });
    </script>

    <script>
        var thumbs = new Swiper(".thumbSwiper", {
            spaceBetween: 10,
            slidesPerView: 4,
            freeMode: true,
            watchSlidesProgress: true,
        });

        var main = new Swiper(".mainSwiper", {
            spaceBetween: 10,
            loop: false,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            thumbs: {
                swiper: thumbs
            }
        });

        var fullThumbs = new Swiper(".fullThumbSwiper", {
            spaceBetween: 10,
            slidesPerView: 5,
            freeMode: true,
            watchSlidesProgress: true,
        });

        // FULLSCREEN MAIN
        var fullSwiper = new Swiper(".fullSwiper", {
            navigation: {
                nextEl: ".fullscreen-gallery .swiper-button-next",
                prevEl: ".fullscreen-gallery .swiper-button-prev",
            },
            thumbs: {
                swiper: fullThumbs
            }
        });

        // OPEN FULLSCREEN ON CLICK
        document.querySelector(".mainSwiper").addEventListener("click", function() {
            document.getElementById("fullscreenGallery").classList.add("active");
            fullSwiper.slideTo(main.activeIndex);
        });

        // CLOSE
        function closeGallery() {
            document.getElementById("fullscreenGallery").classList.remove("active");
        }

        document.querySelectorAll('.nav-link').forEach(link => {

            link.addEventListener('click', function(e) {
                e.preventDefault();

                document.querySelectorAll('.nav-link').forEach(nav => {
                    nav.classList.remove('active');
                });

                this.classList.add('active');

                const target = document.querySelector(this.getAttribute('href'));

                window.scrollTo({
                    top: target.offsetTop - 120,
                    behavior: 'smooth'
                });
            });

        });

        var similarSwiper = new Swiper(".similarSwiper", {
            loop: true,
            spaceBetween: 20,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".similarSwiper .swiper-button-next",
                prevEl: ".similarSwiper .swiper-button-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                576: {
                    slidesPerView: 2
                },
                768: {
                    slidesPerView: 3
                },
                1200: {
                    slidesPerView: 4
                }
            }
        });
    </script>



@endsection
