@extends('frontend.layouts.master')
@section('title', 'Find Your Dream Home')
@section('content')

<style>
.prop-card {
    display: flex;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.09);
    margin-bottom: 24px;
    min-height: 220px;
}
.prop-card-img {
    width: 280px;
    min-width: 280px;
    position: relative;
    overflow: hidden;
    background: #ddd;
}
.prop-card-img .slides {
    width: 100%;
    height: 100%;
    position: relative;
}
.prop-card-img .slides img {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transition: opacity 0.5s ease;
}
.prop-card-img .slides img.active {
    opacity: 1;
}
.prop-card-img .badge-purpose {
    position: absolute;
    top: 10px; left: 10px;
    z-index: 5;
    background: #dc3545;
    color: #fff;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
}
/* Prev/Next arrows */
.prop-card-img .arrow {
    position: absolute;
    top: 50%; transform: translateY(-50%);
    z-index: 5;
    background: rgba(255,255,255,0.85);
    border: none;
    width: 28px; height: 28px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 12px;
    display: flex; align-items: center; justify-content: center;
}
.prop-card-img .arrow.prev { left: 6px; }
.prop-card-img .arrow.next { right: 6px; }
.prop-card-img .arrow.hidden { display: none; }

.prop-card-body {
    flex: 1;
    padding: 18px 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
}
.prop-top-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}
.prop-type-badge {
    background: #e8f9f0;
    color: #28a745;
    border: 1px solid #c3e6cb;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.prop-price {
    font-size: 20px;
    font-weight: 700;
    color: #1a3c5e;
}
.prop-title {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 4px;
}
.prop-title a { color: #222; text-decoration: none; }
.prop-title a:hover { color: #dc3545; }
.prop-location {
    font-size: 13px;
    color: #888;
    margin-bottom: 12px;
}
.prop-location i { color: #dc3545; margin-right: 4px; }
.prop-features {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 16px;
}
.prop-feature-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #444;
}
.prop-feature-item .icon-circle {
    width: 34px; height: 34px;
    background: #f5f5f5;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.prop-feature-item .icon-circle img {
    width: 16px; height: 16px;
    object-fit: contain;
}
.btn-view {
    display: inline-block;
    background: #dc3545;
    color: #fff !important;
    padding: 9px 22px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    align-self: flex-start;
}
.btn-view:hover { background: #b02a37; }

.prop-card-img .arrow {
    position: absolute;
    top: 50%; transform: translateY(-50%);
    z-index: 5;
    background: rgba(220, 53, 69, 0.85);  /* red background */
    border: none;
    width: 32px; height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
    font-weight: 700;
    color: #fff;                           /* white arrow */
    display: flex; align-items: center; justify-content: center;
    transition: background 0.2s ease;
}
.prop-card-img .arrow:hover {
    background: rgba(176, 42, 55, 1);     /* darker red on hover */
}
.prop-card-img .arrow.prev { left: 8px; }
.prop-card-img .arrow.next { right: 8px; }


@media (max-width: 767px) {
    .prop-card { flex-direction: column; }
    .prop-card-img { width: 100%; min-width: 100%; height: 200px; }
}
</style>

<!-- Page Title -->
<div class="page-title" style="background:#f4f4f4 url({{ asset('frontend/img/bg.webp') }});" data-overlay="5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumbs-wrap position-relative z-1">
                    <h2>Listing</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Properties -->
<section class="gray pt-4 pb-4">
    <div class="container">

        @foreach($properties as $property)
        @php
            $imgs = is_array($property->images) ? $property->images : [];
            $propId = 'prop_' . $property->id;
        @endphp

        <div class="prop-card">

            {{-- IMAGE --}}
            <div class="prop-card-img">
                <span class="badge-purpose">{{ ucfirst($property->property_purpose ?? 'Sale') }}</span>

                @if(count($imgs) > 1)
                <button class="arrow prev" onclick="slideImg('{{ $propId }}', -1)">&#8249;</button>
                <button class="arrow next" onclick="slideImg('{{ $propId }}', 1)">&#8250;</button>
                @endif

                <div class="slides" id="{{ $propId }}">
                    @forelse($imgs as $i => $img)
                        <img src="{{ asset('storage/properties/' . $img) }}"
                             alt="{{ $property->title }}"
                             class="{{ $i === 0 ? 'active' : '' }}">
                    @empty
                        <img src="{{ asset('frontend/img/no-image.png') }}"
                             alt="No Image" class="active">
                    @endforelse
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="prop-card-body">

                <div>
                    <div class="prop-top-row">
                        <span class="prop-type-badge">{{ ucfirst($property->property_type ?? 'Property') }}</span>
                        <span class="prop-price">₹{{ number_format($property->price) }}</span>
                    </div>

                    <div class="prop-title">
                        <a href="{{ route('frontend.property.details', $property->slug) }}">
                            {{ $property->title }}
                        </a>
                    </div>

                    <div class="prop-location">
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $property->address ?? 'Location not available' }}
                    </div>

                    <div class="prop-features">
                        @if($property->bedrooms)
                        <div class="prop-feature-item">
                            <div class="icon-circle">
                                <img src="{{ asset('frontend/img/bed.svg') }}">
                            </div>
                            {{ $property->bedrooms }} Beds
                        </div>
                        @endif

                        @if($property->bathrooms)
                        <div class="prop-feature-item">
                            <div class="icon-circle">
                                <img src="{{ asset('frontend/img/bathtub.svg') }}">
                            </div>
                            {{ $property->bathrooms }} Bath
                        </div>
                        @endif

                        @if($property->area_size)
                        <div class="prop-feature-item">
                            <div class="icon-circle">
                                <img src="{{ asset('frontend/img/move.svg') }}">
                            </div>
                            {{ $property->area_size }} {{ $property->area_unit }}
                        </div>
                        @endif
                    </div>
                </div>

                <a href="{{ route('frontend.property.details', $property->slug) }}" class="btn-view">
                    View Detail
                </a>
            </div>

        </div>
        @endforeach

    </div>
</section>

<script>
// Simple slider — no dependency on any external JS library
function slideImg(id, dir) {
    const container = document.getElementById(id);
    if (!container) return;
    const imgs = container.querySelectorAll('img');
    let current = 0;
    imgs.forEach((img, i) => { if (img.classList.contains('active')) current = i; });
    imgs[current].classList.remove('active');
    let next = current + dir;
    if (next < 0) next = imgs.length - 1;
    if (next >= imgs.length) next = 0;
    imgs[next].classList.add('active');
}

// Auto slide every 3 seconds
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.slides').forEach(function (container) {
        const imgs = container.querySelectorAll('img');
        if (imgs.length <= 1) return;
        let current = 0;
        setInterval(function () {
            imgs[current].classList.remove('active');
            current = (current + 1) % imgs.length;
            imgs[current].classList.add('active');
        }, 3000);
    });
});
</script>

@include('frontend.sections.cta-contact')

@endsection