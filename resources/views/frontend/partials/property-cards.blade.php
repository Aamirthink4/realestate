<div class="row g-4">

@forelse($properties as $property)
@php
    $showRooms = !in_array($property->property_type, ['plot', 'commercial']);
@endphp

<div class="col-lg-4 col-md-6 col-sm-12">
    <div class="property-listing property-2 h-100">

        <div class="listing-img-wrapper">
            <div class="_exlio_125">
                {{ ucfirst($property->property_purpose) }}
            </div>

            <div class="list-img-slide">
                <div class="click">
                    @forelse(collect($property->images)->take(3) as $img)
                        <div>
                            <a href="{{ route('frontend.property.details', $property->slug) }}">
                                <img src="{{ asset('storage/properties/' . $img) }}"
                                     class="img-fluid mx-auto"
                                     alt="{{ $property->title }}">
                            </a>
                        </div>
                    @empty
                        <div>
                            <img src="{{ asset('frontend/img/no-image.png') }}"
                                 class="img-fluid mx-auto"
                                 alt="No Image">
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="listing-detail-wrapper">
            <div class="listing-short-detail-wrap">

                <div class="_card_list_flex mb-2">
                    <div class="_card_flex_01">
                        @if($showRooms)
                            <span class="_list_blickes _netork">
                                {{ $property->bedrooms }} Beds
                            </span>
                        @endif
                        <span class="_list_blickes types">
                            {{ ucfirst($property->property_type) }}
                        </span>
                    </div>
                </div>

                <h4 class="listing-name verified">
                    <a href="{{ route('frontend.property.details', $property->slug) }}"
                       class="prt-link-detail">
                        {{ $property->title }}
                    </a>
                </h4>

                <p class="text-muted mb-0">
                    {{ $property->area?->area_name }},
                    {{ $property->city?->city_name }},
                    {{ $property->state?->state_name }}
                </p>

            </div>
        </div>

        <div class="price-features-wrapper">
            <div class="list-fx-features">

                @if($showRooms)
                    <div class="listing-card-info-icon">
                        <img src="{{ asset('frontend/img/bed.svg') }}" width="15">
                        {{ $property->bedrooms }} Beds
                    </div>

                    <div class="listing-card-info-icon">
                        <img src="{{ asset('frontend/img/bathtub.svg') }}" width="15">
                        {{ $property->bathrooms }} Bath
                    </div>
                @endif

                <div class="listing-card-info-icon">
                    <img src="{{ asset('frontend/img/move.svg') }}" width="15">
                    {{ $property->area_size }} {{ $property->area_unit }}
                </div>

            </div>
        </div>

        <div class="listing-detail-footer">
            <div class="footer-first">
                <h6 class="listing-card-info-price mb-0">
                    ₹{{ number_format($property->price) }}
                    <small>/{{ $property->price_type }}</small>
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

@empty
    <div class="col-12 text-center">
        <p>No properties found</p>
    </div>
@endforelse

</div>
