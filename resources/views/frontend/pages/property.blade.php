@extends('frontend.layouts.master')

@section('title', 'Find Your Dream Home')

@section('content')



{{-- ================= Breadcrumb Section ================= --}}

<!-- ============================ Page Title Start================================== -->
<div class="page-title" style="background:#f4f4f4 url({{ asset('frontend/img/bg.webp') }});" data-overlay="5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">

                <div class="breadcrumbs-wrap position-relative z-1">

                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('frontend.home') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Property
                        </li>
                    </ol>

                    <h2>Property</h2>

                </div>

            </div>
        </div>
    </div>
</div>
    <!-- ============================ Page Title End ================================== -->


{{-- ================= Property Section ================= --}}

<section id="property-scroll">
    <div class="container">

        {{-- MAIN HEADING --}}
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10 text-center">
                <div class="sec-heading center mb-4">

                    <h2>Recent Listed Property</h2>

                    <p>
                        Discover the latest properties listed for sale and rent.
                        Browse verified listings with detailed information, images, and pricing.
                    </p>

                </div>
            </div>
        </div>



        {{-- PROPERTY GRID --}}
        <div class="row g-4">

            @forelse($properties as $property)

            <div class="col-lg-3 col-md-6">

                <div class="property-listing property-2 h-100">

                    {{-- IMAGE --}}
                    <div class="listing-img-wrapper">

                        <div class="_exlio_125">
                            For {{ ucfirst($property->property_purpose) }}
                        </div>

                        <div class="list-img-slide">

                            @forelse(is_array($property->images) ? $property->images : [] as $img)

                            <div>
                                <a href="{{ route('frontend.property.details',$property->slug) }}">
                                    <img
                                        src="{{ asset('storage/properties/'.$img) }}"
                                        class="img-fluid mx-auto"
                                        alt="{{ $property->title }}">
                                </a>
                            </div>

                            @empty

                            <div>
                                <img
                                    src="{{ asset('frontend/img/no-image.png') }}"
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

                                    @if (!in_array($property->property_type, ['plot','commercial']))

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
                                            data-id="{{ $property->id }}">

                                            <input
                                                type="checkbox"
                                                class="shortlist-checkbox d-none"
                                                data-id="{{ $property->id }}"
                                                {{ in_array($property->id,$shortlistedIds ?? []) ? 'checked' : '' }}>

                                            <i class="fa-heart
{{ in_array($property->id,$shortlistedIds ?? []) ? 'fa-solid text-danger' : 'fa-regular' }}">
                                            </i>

                                        </label>

                                    </div>
                                </div>

                            </div>



                            <div class="_card_list_flex">
                                <div class="_card_flex_01">

                                    <h4 class="listing-name verified">

                                        <a
                                            href="{{ route('frontend.property.details',$property->slug) }}"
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

                            @if (!in_array($property->property_type,['plot','commercial']))

                            <div class="listing-card-info-icon">
                                <div class="inc-fleat-icon">
                                    <img src="{{ asset('frontend/img/bed.svg') }}" width="15">
                                </div>
                                {{ $property->bedrooms }} Beds
                            </div>


                            <div class="listing-card-info-icon">
                                <div class="inc-fleat-icon">
                                    <img src="{{ asset('frontend/img/bathtub.svg') }}" width="15">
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

                            <a
                                href="{{ route('frontend.property.details',$property->slug) }}"
                                class="prt-view">
                                View Detail
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            @empty

            <div class="col-lg-12 text-center">
                <h4>No Properties Found</h4>
            </div>

            @endforelse

        </div>



        {{-- PAGINATION --}}
        <div class="row mt-5">
            <div class="col-lg-12 text-center">

                {{ $properties->links() }}

            </div>
        </div>


    </div>
</section>



{{-- ================= CSS ================= --}}

<style>
    .property-breadcrumb {
        background-image:url('{{ asset(' frontend/img/bg.webp') }}');
        background-size: cover;
        background-position: center;
        padding: 90px 0;
        position: relative;
    }

    .property-breadcrumb:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: #000;
        opacity: .5;
    }
</style>



@include('frontend.modals.auth')
@include('frontend.modals.contact-agent')

@endsection