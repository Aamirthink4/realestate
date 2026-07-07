@extends('layouts.app')

@section('title', 'Customer Login | Nectar Pure')

@section('content')

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/about-bg-banner.webp') }})">
    <div class="container">
        <h1 class="text-center">Customer Login</h1>
    </div>
</section>

    <div id="login-part" class="pt-30 pb-30">
        <div class="container">
            <div class="row no-gutters justify-content-center">
                <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">
                    <div class="login-form text-center">
                        <div class="logo mb-50">
                            <a href="#"><img src="{{ asset('assets/images/nectarlive-logo.png') }}" alt="Logo"></a>
                        </div>
                        <form method="POST" action="{{ route('customer.login') }}">
                        @csrf
                            <div class="singel-form">
                                <input type="email" name="email" placeholder="Enter your email....">
                            </div>
                            <div class="singel-form">
                                <input type="password" name="password" placeholder="Enter your Password....">
                            </div>
                            <!-- <div class="singel-form">
                               <p>or</p>
                                <ul class="social-loogin">
                                    <li><a href="#"><i class="fa fa-facebook-f"></i>Facebook</a></li>
                                    <li><a href="#"><i class="fa fa-google-plus"></i>Google</a></li>
                                </ul>
                            </div> -->
                            <div class="singel-form pt-30">
                               <button type="submit">Login</button>
                            </div>
                            <div class="singel-form pt-25">
                               <ul class="remember">
                                   <li>
                                       <input type="checkbox" name="checkbox" id="checkbox">
                                        <label for="checkbox"><span></span>Remember Me</label>
                                   </li>
                                   <!-- <li>
                                       <p>Forgot <a href="#">password?</a></p>
                                   </li> -->
                               </ul>
                            </div>
                            <div class="singel-form pt-20">
                                <p>
                                    Don’t have an account?
                                    <a href="{{ route('customer.register') }}">Register</a>
                                </p>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
