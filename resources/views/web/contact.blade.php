@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')


<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>Contact Us</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== MAP PART START ======-->

<!-- <div class="map-part">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div id="contact-map"></div>
                </div>
            </div>
        </div>
    </div>
     -->
<!--====== MAP PART ENDS ======-->

<!--====== CONACT PART START ======-->

<section id="contact-part" class="contact-part comman-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-form ">
                    <h2>Get In Touch</h2>
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('web.contact.submit') }}" data-toggle="validator" autocomplete="off">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="singel-form form-group">
                                    <!-- <label>  Name :</label> -->
                                    <input type="text" name="name" id="name" data-error="First Name is required." required="required" placeholder="Full Name">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="singel-form form-group">
                                    <!-- <label>Email Address :</label> -->
                                    <input type="email" name="email" id="email" data-error="Valid email is required." required="required" placeholder="Email Address">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="singel-form form-group">
                                    <!-- <label>Phone Number:</label> -->
                                    <input type="tel" name="phone" id="phone" data-error="Valid phone number is required."
                                        required="required" placeholder="Phone Number">
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="singel-form form-group">
                                    <!-- <label>Write a message :</label> -->
                                    <textarea name="message" id="message" data-error="Please,leave us a message."
                                        placeholder="Write a Message"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="singel-form">
                                    <button type="submit">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                @if($contactInfo)
                <div class="goggle-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28017.3462064113!2d77.37012175327867!3d28.624718313453872!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ceff135b3084b%3A0x19ccb4e95c69306d!2sSector%2063%2C%20Noida%2C%20Uttar%20Pradesh%20201309!5e0!3m2!1sen!2sin!4v1766047882774!5m2!1sen!2sin" width="100%" height="" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="contact-info pt-20">
                    <h6>Contact Info</h6>
                    <p>At Infinity Solars, we are committed to delivering quality, transparency, and reliable solar solutions in everything we do. We value your trust, welcome your feedback, and are always ready to support you on your journey toward clean and sustainable energy.</p>
                    <ul>
                        <li>
                            <div class="icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="cont pl-15">
                                <p>{{ $contactInfo->address }}</p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="cont pl-15">
                                <p>{{ $contactInfo->email }}</p>
                            </div>
                        </li>
                        <li>
                            <!-- <div class="icon">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="cont pl-15">
                                <p>{{ $contactInfo->phone }}</p>
                            </div> -->
                        </li>
                    </ul>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!--====== CONACT PART ENDS ======-->

@endsection