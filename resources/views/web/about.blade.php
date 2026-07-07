@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')

<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>About Us</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== ABOUT PART START ======-->

<section id="about-part" class="">
    <div class="container">
        <div class="row">
            @if($first)
            <div class="col-lg-6">
                <div class="about-content mt-30 ">
                    <div class="about-content mt-30">
                        <h1><span>{{ $first->title }}</h1>
                        <p>{!! $first->description !!}</p>
                        <p style="padding-bottom: 0;"> <a href="#" class="theme-btn style-two">Read More</a></p>

                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image mt-30">
                    <img src="{{ asset('storage/'.$first->image) }}" alt="About">
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<!--====== ABOUT PART ENDS ======-->

<!--====== OUR STORY PART START ======-->


<section id="about-part" class="about-part">
    <div class="container">
        <div class="row">
            @if($second)
            <div class="col-lg-6 order-lg-1 order-sm-2 order-2">
                <div class="about-image ">
                    <img src="{{ asset('storage/'.$second->image) }}" alt="About">
                    <br><br>
                </div>
            </div>
            <div class="col-lg-6 order-lg-2 order-sm-1 order-1">
                <div class="about-content ">
                    <h1><span>{{ $second->title }}</h1>
                    <p>{!! $second->description !!}</p> <br>
                </div>
            </div>
            @endif
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-mission">
                    <h3>Our Mission</h3>
                    <p>Our mission at Infinity Solars is to deliver reliable, high-quality, and affordable solar energy solutions that empower homes, businesses, and industries to adopt clean and sustainable power. We are committed to excellence in design, installation, and service-ensuring maximum efficiency, long-term savings, and a positive environmental impact for every client.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-mission">
                    <h3>Our Vision</h3>
                    <p>Our vision is to become a leading and trusted solar energy company, driving the transition toward renewable energy and a greener future. We aspire to innovate continuously, expand the use of solar power across communities and industries, and contribute to a cleaner planet by reducing dependence on conventional energy sources.
                    </p>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<!--====== OUR STORY PART ENDS ======-->

<!--====== CLIENT PART START ======-->

<section id="client-part" class="client-part">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center">
                    <h2>Our Core Values</h2>
                    <ul>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <p>At Infinity Solars, our core values guide every decision we make and every solution we deliver. They define our commitment to quality, integrity, and long-term sustainability.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container ">
        <div class="row about-row pt-20">
            <div class="col-lg-3 col-md-6 mb-10">
                <div class="about-box">
                    <div class="about-icon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <div class="about-text">
                        <h3>Quality Excellence</h3>
                        <p>We deliver high-performance solar solutions using certified components, precise engineering, and strict quality checks to ensure long-lasting reliability.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-10">
                <div class="about-box">
                    <div class="about-icon">
                        <i class="fa fa-globe"></i>
                    </div>
                    <div class="about-text">
                        <h3>Customer Commitment</h3>
                        <p>We place our customers at the center of everything we do, offering transparent communication, tailored solutions, and dependable after-sales support.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-10">
                <div class="about-box">
                    <div class="about-icon">
                        <i class="fa fa-search"></i>
                    </div>
                    <div class="about-text">
                        <h3>Integrity & Transparency</h3>
                        <p>We operate with honesty and accountability, maintaining clear processes, fair practices, and ethical standards across all projects.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 ">
                <div class="about-box">
                    <div class="about-icon">
                        <i class="fa fa-search"></i>
                    </div>
                    <div class="about-text">
                        <h3>Sustainable Innovation</h3>
                        <p>We continuously adopt advanced solar technologies and smart designs to promote clean energy and support a sustainable future.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    </div>
</section>

@endsection