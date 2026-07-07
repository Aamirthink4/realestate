@extends('frontend.layouts.master')

@section('title', 'Mission & Vision')

@section('content')

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    :root {
        --or: #e07b30;
        --or-l: #f5a05a;
        --or-pale: #fdf1e8;
        --or-d: #c4621a;
        --dk: #0d1b2e;
        --nv: #162236;
        --tx: #1a2940;
        --mu: #6b7b8f;
        --bd: #dde3ec;
        --wh: #ffffff;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f0f2f7;
    }


    /* ================= Breadcrumb ================= */

    .page-title {
        padding: 120px 0 80px;
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .page-title:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(13, 27, 46, 0.85);
    }

    .breadcrumbs-wrap {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .breadcrumb-title {
        font-size: 40px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 15px;
    }

    .breadcrumb {
        justify-content: center;
        background: transparent;
    }

    .breadcrumb-item a {
        color: #f5a05a;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: #fff;
    }


    /* ===== PAGE BODY ===== */

    .body {
        max-width: 1100px;
        margin: 0 auto;
        padding: 60px 2rem 80px;
    }

    /* ===== CARDS ===== */

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 28px;
        margin-bottom: 56px;
    }

    .mv {
        background: var(--wh);
        border: 1px solid var(--bd);
        border-radius: 20px;
        padding: 40px 36px;
        position: relative;
        overflow: hidden;
        transition: .3s;
    }

    .mv:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 70px rgba(224, 123, 48, .15);
    }

    .ic {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: var(--or-pale);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .lbl {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--or);
        margin-bottom: 8px;
    }

    .ttl {
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .bdy {
        font-size: 14px;
        line-height: 1.8;
        color: #6b7b8f;
    }

    .bg-char {
        position: absolute;
        bottom: -10px;
        right: 10px;
        font-size: 100px;
        font-weight: 900;
        color: rgba(224, 123, 48, .05);
    }


    /* Responsive */

    @media(max-width:768px) {
        .breadcrumb-title {
            font-size: 28px;
        }
    }
</style>


{{-- ================= Breadcrumb ================= --}}

<div class="page-title"
    style="background-image:url('{{ asset('frontend/img/bg.webp') }}');">

    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="breadcrumbs-wrap">

                    <h2 class="breadcrumb-title">
                        Mission & Vision
                    </h2>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item">
                                <a href="{{ url('/') }}">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Mission & Vision
                            </li>

                        </ol>
                    </nav>

                </div>

            </div>
        </div>
    </div>
</div>


{{-- ================= BODY ================= --}}

<div class="body">

    <div class="cards">

        {{-- Mission --}}

        <div class="mv">

            <div class="ic">
                <svg viewBox="0 0 24 24" fill="none" stroke="#e07b30" stroke-width="2">
                    <circle cx="12" cy="12" r="9" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </div>

            <div class="lbl">Our Mission</div>

            <div class="ttl">
                Simplifying Property Search for Every Indian Family
            </div>

            <p class="bdy">
                Our mission is to make real estate accessible, honest, and efficient for buyers,
                sellers, and renters across India. We connect people with verified listings,
                expert guidance, and seamless tools.
            </p>

            <div class="bg-char">M</div>

        </div>


        {{-- Vision --}}

        <div class="mv">

            <div class="ic">
                <svg viewBox="0 0 24 24" fill="none" stroke="#e07b30" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </div>

            <div class="lbl">Our Vision</div>

            <div class="ttl">
                India's Most Trusted Real Estate Platform by 2030
            </div>

            <p class="bdy">
                We envision a future where every Indian can access transparent,
                technology-driven real estate solutions and confidently
                begin their property journey.
            </p>

            <div class="bg-char">V</div>

        </div>

    </div>

</div>


@endsection