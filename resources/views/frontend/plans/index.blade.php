@extends('frontend.layouts.master')
@section('title', 'Choose Your Plan')
@section('content')
<style>
    /* ================= GLOBAL RESET ================= */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Inter, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #dbeafe, #eef2ff, #f8fafc);
    }

    /* ================= MAIN CONTAINER ================= */
    .mb-container {
        width: 78%;
        max-width: 1420px;
        margin: auto;
        padding: 30px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    }

    /* ================= TITLE ================= */
    .mb-title {
        text-align: center;
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 26px;
        color: #111827;
    }

    /* ================= GRID TABLE ================= */
    .mb-row {
        display: grid;
        grid-template-columns: 260px repeat(4, 1fr);
        column-gap: 18px;
        /* ← controls Silver–Gold spacing */
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    }

    .mb-cell {
        padding: 20px 16px;
        text-align: center;
        position: relative;
    }

    .mb-cell:first-child {
        text-align: left;
        font-weight: 600;
        color: #374151;
    }

    /* ================= HEADER CARDS ================= */
    .mb-head {
        border-radius: 18px;
        background: #fff;
        cursor: pointer;
        transition: .35s;
        border: 1px solid rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .mb-head:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
    }

    /* Shine Sweep Animation */
    .mb-head::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg,
                transparent 30%,
                rgba(255, 255, 255, .7),
                transparent 70%);
        transform: translateX(-100%);
        transition: .7s;
    }

    .mb-head:hover::before {
        transform: translateX(100%);
    }

    /* Active Column Highlight */
    .active {
        background: linear-gradient(to bottom,
                rgba(37, 99, 235, .08),
                transparent);
    }

    /* ================= PACKAGE TEXT ================= */
    .mb-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .mb-mrp {
        font-size: 13px;
        text-decoration: line-through;
        color: #9ca3af;
    }

    .mb-off {
        font-size: 11px;
        background: #ef4444;
        color: #fff;
        padding: 3px 8px;
        border-radius: 20px;
        margin-left: 6px;
    }

    .mb-price {
        font-size: 26px;
        font-weight: 800;
        margin-top: 6px;
    }

    /* ================= TAGS ================= */
    .mb-tag {
        position: absolute;
        top: -1px;
        /* Moves tag upward */
        right: 12px;
        font-size: 10px;
        padding: 6px 12px;
        border-radius: 20px;
        color: #fff;
        font-weight: 600;
        background: linear-gradient(135deg, #f59e0b, #f97316);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        z-index: 5;
    }

    /* ================= BUY BUTTON ================= */
    .mb-btn {
        display: inline-block;
        padding: 11px 26px;
        border-radius: 40px;
        background: linear-gradient(135deg, #2563eb, #06b6d4);
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: .3s;
    }

    .mb-btn:hover {
        transform: scale(1.05);
    }

    /* ================= BENEFITS TEXT ================= */
    .mb-text {
        font-size: 15px;
        color: #4b5563;
    }

    /* ================= PROGRESS CIRCLE ================= */
    .mb-progress {
        position: relative;
        width: 56px;
        height: 56px;
        margin: auto;
    }

    .mb-progress svg {
        transform: rotate(-90deg);
    }

    .mb-progress circle {
        fill: none;
        stroke-width: 10;
        stroke-linecap: round;
    }

    .mb-progress .bg {
        stroke: #e5e7eb;
    }

    .mb-progress .meter {
        stroke: #009681;
        stroke-dasharray: 440;
        stroke-dashoffset: 440;
        transition: 1.1s ease;
    }

    .mb-percent {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
    }

    /* ================= FOOTNOTE ================= */
    .mb-note {
        margin-top: 18px;
        font-size: 13px;
        color: #6b7280;
        line-height: 1.5;
    }

    /* ================= MOBILE STACK ================= */
    @media(max-width:900px) {

        .mb-row {
            grid-template-columns: 1fr;
            border: none;
            margin-bottom: 14px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .mb-cell {
            text-align: left !important;
            padding: 14px 18px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .mb-cell:last-child {
            border-bottom: none;
        }
    }

    .mb-cell.active {
        background: linear-gradient(to bottom,
                rgba(37, 99, 235, .10),
                rgba(6, 182, 212, .03));
        transform: translateY(-3px);
        z-index: 2;
    }

    .mb-cell.active::before {
        content: "";
        position: absolute;
        inset: 4px 6px;
        border-radius: 16px;
        background: #fff;
        box-shadow:
            0 10px 25px rgba(0, 0, 0, 0.08),
            0 4px 10px rgba(0, 0, 0, 0.05);
        z-index: -1;
    }

    .mb-cell.active::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 18px;
        padding: 1px;
        background: linear-gradient(135deg,
                rgba(37, 99, 235, .35),
                rgba(6, 182, 212, .25));
        -webkit-mask:
            linear-gradient(#000 0 0) content-box,
            linear-gradient(#000 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        z-index: 3;
        pointer-events: none;
    }

    .mb-cell {
        transition:
            transform .28s ease,
            background .28s ease,
            box-shadow .28s ease;
    }

    .mb-row {
        position: relative;
        isolation: isolate;
    }
</style>

<div class="mb-container mt-5 mb-5">
    <div class="mb-title">SELECT A PACKAGE TO POST A PROPERTY</div>

    <!-- ================= HEADER ================= -->
    <div class="mb-row">
        <div class="mb-cell"></div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell mb-head {{ $index==0?'active':'' }}" onclick="setActive({{ $index+1 }})">

            @if($plan->name == 'Diamond')
            <div class="mb-tag">TOP SELLER</div>
            @endif

            @if($plan->name == 'Titanium')
            <div class="mb-tag">VALUE PACK</div>
            @endif

            <div class="mb-name">{{ $plan->name }}</div>

            <div>
                <span class="mb-mrp">₹ {{ $plan->price * 2 }}</span>
                <span class="mb-off">50% off</span>
            </div>

            <div class="mb-price">₹ {{ $plan->price }}</div>
        </div>
        @endforeach
    </div>

    <!-- ================= BUY ROW ================= -->
    <div class="mb-row">
        <div class="mb-cell"></div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell {{ $index==0?'active':'' }}">
            <form action="{{ route('plans.buy',$plan->id) }}" method="POST">
                @csrf
                <button type="submit" class="mb-btn" style="border:none;">
                    Buy Now
                </button>
            </form>
        </div>
        @endforeach
    </div>

    <!-- ================= ENQUIRIES ================= -->
    <div class="mb-row">
        <div class="mb-cell">No. of Enquiries</div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell {{ $index==0?'active':'' }} mb-text">
            Upto {{ $plan->property_limit * 10 }} Enquiries
        </div>
        @endforeach
    </div>

    <!-- ================= POSITION ================= -->
    <div class="mb-row">
        <div class="mb-cell">Higher Position in Search</div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell {{ $index==0?'active':'' }} mb-text">
            {{ $plan->property_limit }} Days
        </div>
        @endforeach
    </div>

    <!-- ================= VISIBILITY ================= -->
    <div class="mb-row">
        <div class="mb-cell">Property Visibility</div>

        @foreach($plans as $index => $plan)
        @php
        $visibility = min(60 + ($plan->property_limit * 2), 98);
        @endphp

        <div class="mb-cell {{ $index==0?'active':'' }}">
            <div class="mb-progress" data-value="{{ $visibility }}">
                <svg viewBox="0 0 160 160">
                    <circle class="bg" cx="80" cy="80" r="70" />
                    <circle class="meter" cx="80" cy="80" r="70" />
                </svg>
                <div class="mb-percent">{{ $visibility }}%</div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- ================= VALIDITY ================= -->
    <div class="mb-row">
        <div class="mb-cell">Validity</div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell {{ $index==0?'active':'' }} mb-text">
            {{ $plan->duration_days ?? 'Lifetime' }} Days
        </div>
        @endforeach
    </div>

    <!-- ================= EMAIL PROMOTION ================= -->
    <div class="mb-row">
        <div class="mb-cell">Emails to Promote your Property</div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell {{ $index==0?'active':'' }} mb-text">
            {{ $plan->property_limit >= 25 ? $plan->property_limit * 20 . ' Emails' : 'Not Available' }}
        </div>
        @endforeach
    </div>

    <!-- ================= AI PROP VIDEO ================= -->
    <div class="mb-row">
        <div class="mb-cell">AI Prop Video</div>

        @foreach($plans as $index => $plan)
        <div class="mb-cell {{ $index==0?'active':'' }} mb-text">
            Get AI Property Video
        </div>
        @endforeach
    </div>

    <div class="mb-note">
        *Property Photoshoot service is available in select cities only- Delhi NCR, Mumbai, Navi Mumbai, Thane, Pune, Bangalore, Hyderabad, Chennai, Kolkata, & Ahmedabad.
    </div>
</div>

@endsection