@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')


<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>Blogs</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== BLOG PART START ======-->

<section id="blog-part" class="pt-65 pb-30">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title text-center pb-15">
                    <h2>Our Latest Blogs</h2>
                    <ul>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                        <li></li>
                    </ul>
                    <p>Read our latest blogs featuring expert insights, helpful tips, and trending topics designed to keep you informed and inspired.</p>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($blogs as $blog)
            <div class="col-lg-4 col-md-6">
                <div class="singel-blog mt-30">
                    <div class="blog-thum">
                        <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}">

                        <div class="date text-center">
                            @if($blog->date)
                            <h3>{{ \Carbon\Carbon::parse($blog->date)->format('d') }}</h3>
                            <span>{{ \Carbon\Carbon::parse($blog->date)->format('M Y') }}</span>
                            @else
                            <h3>{{ $blog->created_at->format('d') }}</h3>
                            <span>{{ $blog->created_at->format('M Y') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="blog-cont pt-25">
                        <a href="{{ route('web.blog.details', $blog->slug) }}">
                            <h5>{{ $blog->title }}</h5>
                        </a>

                        <p>
                            {{ Str::limit(strip_tags($blog->description), 120) }}
                        </p>

                        <a href="{{ route('web.blog.details', $blog->slug) }}">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

<!--====== BLOG PART ENDS ======-->

@endsection