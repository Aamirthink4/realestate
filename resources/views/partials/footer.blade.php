    <!--====== FOOTER PART START ======-->

    <footer id="footer-part" class="">
        <div class="container ">


            <div class="footer pt-20 pb-45">
                <div class="row">
                    <div class="col-lg-5 col-md-6">
                        <div class="footer-about pt-30">
                            <a href="{{ route('home') }}"><img src="{{ asset('assets/images/solar-logo.webp') }}" alt="logo"></a>
                            <p>Infinity Solars represents a thoughtful and responsible use of solar energy, where efficiency and innovation come together to help people and businesses move toward a cleaner, more sustainable future.</p>
                            <span><i class="fa fa-globe"></i><a href="https://infinitysolars.com">www.infinitysolars.com</a></span>
                            <div class="follow-us-bx">

                                <!-- Social Box -->
                                <ul class="social-box">
                                    @if($socialSetting)
                                    @if($socialSetting->facebook_status == 1)
                                    <li><a href="{{ $socialSetting->facebook }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    @endif
                                    @if($socialSetting->instagram_status == 1)
                                    <li><a href="{{ $socialSetting->instagram }}" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                    @endif
                                    @if($socialSetting->twitter_status == 1)
                                    <li><a href="{{ $socialSetting->twitter }}" target="_blank"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    @endif
                                    @if($socialSetting->youtube_status == 1)
                                    <li> <a href="{{ $socialSetting->youtube }}" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
                                    @endif
                                    @else
                                    <p>No about us data found.</p>
                                    @endif
                                </ul>

                                <!-- End Social Box -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="footer-title pt-30">
                            <h5>Quick Links</h5>
                        </div>
                        <div class="footer-info">
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('web.about') }}">About Us</a></li>
                                <li><a href="{{ route('web.blog') }}">Latest Blogs</a></li>
                                <li><a href="{{ route('web.contact') }}">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <div class="footer-title pt-30">
                            <h5>Information</h5>
                        </div>
                        <div class="footer-info">
                            <ul>

                                <li><a href="#">Delivery Information</a></li>
                                <li><a href="#">Privacy Policy</a></li>
                                <li><a href="#">Terms & Conditions</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="footer-title pt-30">
                            <h5>Get In Tuch</h5>
                        </div>
                        <div class="footer-address">
                            <ul>
                                <li>
                                    <div class="icon map-i">
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                    <div class="address">
                                        <h5>Infinity Solars</h5>
                                        <p>AltF Mohan Cooperative -<br> Block B, 3rd Floor TR-319, <br>Delhi 110044</p>
                                    </div>
                                </li>
                                <!-- <li>
                                    <div class="icon">
                                        <i class="fa fa-volume-control-phone"></i>
                                    </div>
                                    <div class="address">
                                        <p>+00123654789</p>
                                    </div>
                                </li> -->
                                <li>
                                    <div class="icon">
                                        <i class="fa fa-envelope-o"></i>
                                    </div>
                                    <div class="address">
                                        <p>info@infinitysolars.com</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright pt-15 pb-15 text-center">
            <p>&copy; All Rights Reserved <span>Infinity Solars</span> 2026.</p>
        </div>

    </footer>

    <!--====== FOOTER PART ENDS ======-->