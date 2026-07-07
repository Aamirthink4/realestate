<div class="col-lg-4 col-md-6 mb-4">

    <a href="{{ route('frontend.property.details', $item->property->slug) }}">

        <div class="viewed-card">

            <div class="viewed-img">

                <img src="{{ asset('storage/properties/' . $item->property->first_image) }}">

                <span class="price-tag">
                    ₹ {{ number_format($item->property->price) }}
                </span>

            </div>

            <div class="viewed-content">

                <h6>{{ $item->property->title }}</h6>

                <p class="location">
                    {{ $item->property->address }}
                </p>

            </div>

        </div>

    </a>

</div>
