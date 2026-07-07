@extends('layouts.app')

@section('title', 'Customer Register | Nectar Pure')

@section('content')

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/about-bg-banner.webp') }})">
    <div class="container">
        <h1 class="text-center">Customer Registration</h1>
    </div>
</section>
  <div id="login-part" class="pt-30 pb-30">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="login-form text-center">
 <div class="logo mb-50">
                            <a href="#"><img src="{{ asset('assets/images/nectarlive-logo.png') }}" alt="Logo"></a>
                        </div>
                    <form method="POST" action="{{ route('customer.register') }}">
                        @csrf

                        <div class="singel-form">
                            <input type="text" name="name" placeholder="Full Name" required>
                        </div>

                        <div class="singel-form">
                            <input type="email" name="email" placeholder="Email" required>
                        </div>

                        <div class="singel-form">
                            <input type="password" name="password" placeholder="Password" required>
                        </div>

                        <div class="singel-form">
                            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
                        </div>

                        <div class="singel-form pt-20">
                            <button type="submit">Register</button>
                        </div>

                        <div class="singel-form pt-20">
                            <p>
                                Already have an account?
                                <a href="{{ route('customer.login') }}">Login</a>
                            </p>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>      

@endsection
