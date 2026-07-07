@extends('frontend.layouts.master')

@section('content')

<div class="pricing-section py-5">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Choose Your Plan</h2>
            <p class="text-muted">Simple pricing. No hidden charges.</p>
        </div>

        <div class="row justify-content-center g-4">

            @foreach($plans as $index => $plan)

            <div class="col-lg-4 col-md-6">

                <div class="pricing-card {{ $index == 1 ? 'active-plan' : '' }}">

                    @if($index == 1)
                        <div class="badge-popular">Most Popular</div>
                    @endif

                    <h5 class="plan-title">{{ $plan->name }}</h5>

                    <div class="price-wrapper">
                        <span class="currency">₹</span>
                        <span class="amount">{{ $plan->price }}</span>
                        <span class="duration">/ {{ $plan->duration_days }} Days</span>
                    </div>

                    <ul class="features">
                        <li>✔ {{ $plan->inquiry_limit }} Enquiries</li>
                        <li>✔ Valid for {{ $plan->duration_days }} Days</li>
                        <li>✔ Email Support</li>
                        <li>✔ Instant Activation</li>
                    </ul>

                    <form method="POST" action="{{ route('subscription.activate') }}">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                        <input type="hidden" name="email" value="{{ session('guest_subscription.email') }}">
                        <input type="hidden" name="phone" value="{{ session('guest_subscription.phone') }}">

                        <button class="btn-select">
                            Select Plan
                        </button>
                    </form>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>


<style>

/* Section Background */
.pricing-section {
    background: linear-gradient(135deg, #f8f9fa, #eef2f7);
}

/* Card Design */
.pricing-card {
    background: #fff;
    border-radius: 20px;
    padding: 40px 30px;
    text-align: center;
    position: relative;
    transition: 0.3s ease;
    box-shadow: 0 15px 35px rgba(0,0,0,0.06);
}

.pricing-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.08);
}

/* Popular Plan */
.active-plan {
    border: 2px solid #0d6efd;
    transform: scale(1.05);
}

/* Badge */
.badge-popular {
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: #0d6efd;
    color: #fff;
    font-size: 12px;
    padding: 6px 15px;
    border-radius: 30px;
    font-weight: 600;
}

/* Plan Title */
.plan-title {
    font-weight: 600;
    margin-bottom: 20px;
}

/* Price Styling */
.price-wrapper {
    margin-bottom: 25px;
}

.currency {
    font-size: 18px;
    vertical-align: top;
    font-weight: 500;
}

.amount {
    font-size: 36px;   /* Reduced size */
    font-weight: 700;
}

.duration {
    font-size: 14px;
    color: #777;
}

/* Features */
.features {
    list-style: none;
    padding: 0;
    margin-bottom: 30px;
}

.features li {
    margin-bottom: 10px;
    color: #555;
}

/* Button */
.btn-select {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: #0d6efd;
    color: #fff;
    font-weight: 600;
    transition: 0.3s;
}

.btn-select:hover {
    background: #084298;
}

</style>

@endsection