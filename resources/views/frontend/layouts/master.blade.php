<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Real Estate')</title>

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" ...>
    <link href="{{ asset('frontend/css/styles.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://themify.me/themify-icons.css">

    @stack('styles')
</head>

<body class="yellow-skin">

    <div class="preloader"></div>

    <div id="main-wrapper">

        @if(Route::is('frontend.property.details') || Route::is('customer.dashboard') || Route::is('customer.listing') || Route::is('customer.properties') ||  Route::is('property.create') || Route::is('customer.property.edit') || Route::is('customer.property.details') || Route::is('subscription.plans') || Route::is('plans.show'))
        @include('frontend.layouts.header-detail')
        @include('frontend.modals.auth')
        @else
        @include('frontend.layouts.header')
        @include('frontend.modals.auth')
        @endif

        <div class="clearfix"></div>

        <!-- Main content will be yielded here -->
        @yield('content')

        @include('frontend.layouts.footer')

    </div>

    <!-- Back to top -->
    <a id="back2Top" class="top-scroll" href="#"><i class="fa-solid fa-arrow-up"></i></a>

    <!-- All common JS at the bottom -->
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <!-- <script src="{{ asset('frontend/js/popper.min.js') }}"></script> -->
    <!-- <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script> -->
    <script src="{{ asset('frontend/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('frontend/js/select2.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.js') }}"></script>
    <script src="{{ asset('frontend/js/slider-bg.js') }}"></script>
    <script src="{{ asset('frontend/js/lightbox.js') }}"></script>
    <script src="{{ asset('frontend/js/imagesloaded.js') }}"></script>
    <script src="{{ asset('frontend/js/daterangepicker.js') }}"></script>
    <script src="{{ asset('frontend/js/custom.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
    </script>

    @stack('scripts')

</body>

</html>