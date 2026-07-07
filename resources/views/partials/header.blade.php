       <!--====== PREALOADER PART START ======-->

       <div class="preloader">
           <div class="thecube">
               <div class="cube c1"></div>
               <div class="cube c2"></div>
               <div class="cube c4"></div>
               <div class="cube c3"></div>
           </div>
       </div>

       <!--====== PREALOADER PART START ======-->

       <header id="header-part">
           <!--===== HEADER TOP START =====-->
           <div class="header-top pt-15 pb-15">
               <div class="container">
                   <div class="row">
                       <div class="col-lg-12 col-xl-12">
                           <div class="address text-center text-lg-right">
                               <ul class="top-info-list">
                                   <li> <a href="tel:{{ $contactInfo->phone }}"> <i class="fa-regular fa-phone"></i>+91{{ $contactInfo->phone }}</a></li> |
                                   <li><a href="mailto:{{ $contactInfo->email }}"><i class="fa-regular fa-envelope"></i>{{ $contactInfo->email }}</a></li>
                               </ul>
                           </div>
                       </div>
                   </div><!-- row -->

               </div> <!-- container -->
           </div>
           <!--===== HEADER TOP ENDS =====-->

           <!--===== NAVBAR START =====-->
           <div class="navigation">
               <div class="container">
                   <div class="row no-gutters">
                       <div class="col-lg-11 col-9">
                           <nav class="navbar navbar-expand-lg">

                               <a class="navbar-brand" href="{{ route('home') }}">
                                   <img src="{{ asset('assets/images/solar-logo.webp') }}" alt="Logo">
                               </a> <!-- Logo -->

                               <button class="navbar-toggler" type="button" data-toggle="collapse"
                                   data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                   aria-expanded="false" aria-label="Toggle navigation">
                                   <span class="icon-bar"></span>
                                   <span class="icon-bar"></span>
                                   <span class="icon-bar"></span>
                               </button> <!-- toggle Button -->

                               <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                   <ul class="navbar-nav m-auto">
                                       <li class="nav-item">
                                           <a class="active" href="{{ route('home') }}">Home</a>

                                       </li>
                                       <li class="nav-item">
                                           <a href="{{ route('web.about') }}">About Us</a>
                                       </li>
                                       <li class="nav-item">
                                           <a href="#"> Products</a>
                                           <ul class="sub-menu">
                                               @foreach($productService as $item)
                                               <li class="li"><a href="{{ route('productService', $item->slug) }}">{{ $item->title }}</a></li>
                                               @endforeach
                                           </ul>
                                       </li>

                                       <li class="nav-item">
                                           <a href="{{ route('web.blog') }}">Latest Blog</a>
                                           <!-- <ul class="sub-menu">
                                            <li class="li"><a href="#">Blog</a></li>
                                            <li class="li"><a href="#">Blog Details</a></li>
                                        </ul> -->
                                       </li>
                                       <li class="nav-item">
                                           <a href="{{ route('web.contact') }}">Contact Us</a>
                                       </li>
                                   </ul>
                               </div>
                           </nav> <!-- nav -->
                       </div>
                       <div class="col-lg-1 col-3">
                           <div class="cart-search text-right">
                               <ul>
                                   @php
                                   $cartCount = 0;
                                   foreach(session('cart', []) as $item){
                                   $cartCount += $item['qty'];
                                   }
                                   @endphp
                                   <!-- <li>
                                       <a href="{{ route('web.cart') }}">
                                           <i class="fa fa-shopping-basket"></i>
                                           <span id="cart-count">{{ $cartCount ?? count(session('cart', [])) }}</span>
                                       </a>
                                   </li> -->
                                   <li class="user-dropdown">

                                       <!-- USER ICON -->
                                       <a href="javascript:void(0)" class="user-toggle">
                                           <i class="fa-regular fa-user"></i>
                                       </a>

                                       <!-- DROPDOWN -->
                                       <ul class="login_menu">

                                           @auth('customer')
                                           <!-- LOGGED IN -->
                                           <li>
                                               <a href="javascript:void(0)">
                                                   {{ Auth::guard('customer')->user()->name }}
                                               </a>
                                           </li>

                                           <li>
                                               <a href="{{ route('customer.logout') }}"
                                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                   Logout
                                               </a>

                                               <form id="logout-form"
                                                   action="{{ route('customer.logout') }}"
                                                   method="POST"
                                                   style="display:none;">
                                                   @csrf
                                               </form>
                                           </li>

                                           @else
                                           <!-- LOGGED OUT -->
                                           <li>
                                               <a href="{{ route('customer.login') }}">Customer</a>
                                           </li>

                                           <li class="has-sub">
                                               <a href="javascript:void(0)" class="tech-toggle">Technician</a>
                                               <ul class="sub-menu">
                                                   <li><a href="#">Installation</a></li>
                                                   <li><a href="#">Service</a></li>
                                               </ul>
                                           </li>
                                           @endauth

                                       </ul>
                                   </li>


                                   </li>
                               </ul>
                           </div> <!-- cart search -->
                       </div>
                   </div> <!-- row -->
               </div> <!-- container -->
           </div>
           <!--===== NAVBAR ENDS =====-->
       </header>

       <!--====== PREALOADER PART START ======-->

       <div class="preloader">
           <div class="thecube">
               <div class="cube c1"></div>
               <div class="cube c2"></div>
               <div class="cube c4"></div>
               <div class="cube c3"></div>
           </div>
       </div>

       <!--====== PREALOADER PART START ======-->