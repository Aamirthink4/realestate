@extends('layouts.app')

@section('title', 'Home | Nectar Live')

@section('content')

<!--====== SLIDER PART START ======-->

<!-- main-slider -->
<section class="main-slider">
    <div class="pattern-layer" style="background-image: url({{asset('assets/images/icons/pattern-1.png') }})"></div>
    <div class="main-slider-carousel owl-carousel owl-theme">
        @foreach($banners as $banner)
        <div class="slide">
            <div class="large-container-fluid">
                <div id="starshine">
                    <div class="shine shine-two shine-1">1</div>
                    <div class="shine shine-two shine-2">2</div>
                    <div class="shine shine-two shine-3">3</div>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="top-text">{{ $banner->sub_title }}</div>
                            <h2>{{ $banner->title }}</h2>
                            <div class="text">{!! $banner->description !!}</div>
                            <div class="btn-box">
                                <a href="{{ route('web.about') }}" class="theme-btn style-one">Read More</a>
                                <!-- <a href="product.php" class="theme-btn style-two">Our Products</a> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image-box">
                            <div class="bg-layer" style="background-image: url({{ asset('storage/' . $banner->background_image) }});"></div>
                            <figure class="image"><img src="{{ asset('storage/' . $banner->image) }}" alt=""></figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</section>
<!-- main-slider end -->

<!--====== SLIDER PART ENDS ======-->

<!--====== video PART START ======-->
<section id="video-part" class="video-part">
    <div class="container-fluid">
        <div class="row justify-content-center">

        </div>
        <div class="row">
            @if($aboutus)
            <div class="col-lg-6">
                <div class="about-content mt-30">
                    <h1>{{ $aboutus->title }}</h1>
                    <p>{!! $aboutus->description !!}</p>
                    <p style="padding-bottom: 0;"> <a href="#" class="theme-btn style-two">Read More</a></p>

                </div>
            </div>
            <div class="col-lg-6 ">

                <div class="video pt-30">
                    <img src="{{ asset('storage/' . $aboutus->image) }}" alt="Video">
                    <div class="icon">
                        <a class="videi-popup" href="https://youtu.be/IBr798ZSOx4"><i class="fa fa-play"></i></a>
                    </div>
                    @else
                    <p>No about us data found.</p>
                    @endif
                </div> <!-- row -->
            </div>
        </div>
    </div>
</section>

<!--====== video PART ENDS ======-->
<!--====== Product Service  START ======-->

@foreach ($productService as $service)
<section id="{{ $service->slug }}" class="service-section service-nav">
    <div class="container-fluid">

        {{-- Section Title --}}
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center pb-4">
                    <h2>{{ $service->title }}</h2>
                    <ul>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- <div class="row align-items-center"> -->
        <div class="row">

            {{-- IMAGE COLUMN --}}
            <div class="col-lg-7
                {{ $loop->index % 2 == 1 ? 'order-lg-2' : '' }}">
                <div class="carousel owl-carousel">

                    @if($service->image_one)
                    <div class="card">
                        <div class="box">
                            <img src="{{ asset('storage/'.$service->image_one) }}" alt="{{ $service->title }}">
                        </div>
                    </div>
                    @endif

                    @if($service->image_two)
                    <div class="card">
                        <div class="box">
                            <img src="{{ asset('storage/'.$service->image_two) }}" alt="{{ $service->title }}">
                        </div>
                    </div>
                    @endif

                    @if($service->image_three)
                    <div class="card">
                        <div class="box">
                            <img src="{{ asset('storage/'.$service->image_three) }}" alt="{{ $service->title }}">
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- CONTENT COLUMN --}}
            <div class="col-lg-5
                {{ $loop->index % 2 == 1 ? 'order-lg-1 text-lg-end' : '' }}">

                <p style="text-align: justify;">
                    {!! $service->description !!}
                </p>

                <a href="{{ route('productService', $service->slug) }}"
                    class="theme-btn style-two mt-3">
                    Read More
                </a>
            </div>

        </div>
    </div>
</section>
@endforeach
<!--====== Product Service  ENDS ======-->


<!--====== TRUSTED CLIENT PART START ======-->

<!-- <section id="trusted-clients-part" class="bg_cover " style="background-image: url({{ asset('assets/images/trusted-clients/1920.webp') }})">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-4">
                <div class="trusted-clients-logo text-center pt-30">
                    <img src="{{ asset('assets/images/trusted-clients/trust-seal.webp') }}" alt="Logo">
                    <h5>Nectar Live</h5>
                    <ul>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                        <li><i class="fa fa-star"></i></li>
                    </ul>
                    <h2>5.0</h2>
                </div>
            </div>
            <div class="col-lg-5 col-md-8">
                <div class="trusted-slied owl-carousel pt-30">
                    @forelse($clientReviews as $review)
                    <div class="trusted-clients-discription  mb-40">
                        <h2>{{ $review->title }}</h2>
                        <p>{!! $review->description !!}</p>

                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section> -->

<!--====== TRUSTED CLIENT PART ENDS ======-->
<!--====== SERVICES PART START ======-->

<section id="services-part" class="services-part">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center">
                    <h2>Why Infinity Solars Is the Smart Solar Choice</h2>
                    <ul>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <p>Choosing a solar energy partner requires trust, technical expertise, and long-term reliability. Infinity Solars stands apart through proven processes, quality infrastructure, and a strong customer-first approach—delivering dependable solar solutions you can rely on.</p>
                </div>
            </div>
        </div>
        <div class="row">
            @forelse($whyChooseUs as $index => $item)
            <div class="col-lg-6">
                <div class="singel-services  {{ $index % 2 == 0 ? 'line-r' : '' }}">
                    <div class="services-icon pt-45">
                        <!-- <img src="{{ asset('storage/'.$item->icon) }}" alt="{{ $item->title }}"> -->
                    </div>
                    <div class="services-cont  pl-70 pr-10">
                        <h4>{{ $item->title }}</h4>
                        <p>{!! $item->description !!}</p>
                        <!-- <a href="#">Read More <span><i class="fa fa-long-arrow-right"></i></span></a> -->
                    </div>
                </div>
            </div>
            @if($index == 1)
            <div class="col-lg-12">
                <div class="line-b d-none d-lg-block"></div>
            </div>
            @endif
            @empty
            <div class="col-lg-12 text-center">
                <p>No data found.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!--====== SERVICES PART ENDS ======-->
<!--====== CLIENT PART START ======-->

<!-- <section id="client-part" class="client-part">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center">
                    <img src="{{ asset('assets/images/client/c.png') }}" alt="icon">
                    <h2>What Our Clients Say</h2>
                    <ul>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <p>Real feedback from our happy customers</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="client-slied owl-carousel">

                @forelse($testimonials as $testimonial)
                <div class="col-lg-12">
                    <div class="singel-client mt-30">

                        <div class="client-thum">

                            <div class="client-head">
                                <h5>{{ $testimonial->name }}</h5>
                                <span>{{ $testimonial->designation }}</span>
                            </div>
                        </div>

                        <div class="client-text mt-35">
                            <p>{!! $testimonial->description !!}</p>
                        </div>

                    </div>
                </div>
                @empty
                <div class="col-lg-12 text-center">
                    <p>No testimonials available.</p>
                </div>
                @endforelse

            </div>
        </div>

    </div>
</section> -->


<!--====== CLIENT PART ENDS ======-->
<!--====== BLOG PART START ======-->

<section id="blog-part" class="blog-part">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center ">
                    <h2>Our Latest Blogs</h2>
                    <ul>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <p>Discover knowledge-driven content focused on purity, wellness, and sustainable hydration.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="blog-slied owl-carousel">
                @foreach($blogs as $blog)
                <div class="col-lg-12">
                    <div class="singel-blog mt-30">
                        <div class="blog-thum">
                            <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">

                            <div class="date text-center">
                                <h3>{{ \Carbon\Carbon::parse($blog->date)->format('d') }}</h3>
                                <span>{{ \Carbon\Carbon::parse($blog->date)->format('M Y') }}</span>
                            </div>
                        </div>

                        <div class="blog-cont pt-25">
                            <a href="{{ route('web.blog.details', $blog->slug) }}">
                                <h5>{{ $blog->title }}</h5>
                            </a>

                            <p>{!! Str::limit(strip_tags($blog->description), 120) !!}</p>

                            <a href="{{ route('web.blog.details', $blog->slug) }}">Read More</a>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</section>

<!--====== BLOG PART ENDS ======-->
<!--====== DELIVERY PART START ======-->

<section id="delivery-part" class="bg_cover " data-overlay="8" style="background-image: url({{
                                    $serviceArea && $serviceArea->background_image
                                    ? asset('storage/'.$serviceArea->background_image)
                                    : asset('assets/images/bg-2.jpg')
                                }})">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-7 offset-lg-1">
                <div class="delivery-text  pb-30">
                    <!-- <h2>Water Delivery 10 k.m. Free Service</h2> -->
                    <h2>{{ $serviceArea->title ?? 'Our Service Area' }}</h2>
                    <p> {!! $serviceArea->description ?? '' !!}</p>
                    <a href="{{ route('web.blog') }}">Read More</a>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="up-down text-center">
                    <div class="up-down-box">
                        <a href="#">
                            <ul>
                                <li></li>
                                <li></li>
                                <li></li>
                            </ul>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="delivery-image d-none d-lg-block">
        <!-- <img src="{{ asset('assets/images/salesman.png') }}" alt="Iamge"> -->
    </div>
</section>

<!--====== DELIVERY PART ENDS ======-->



@endsection