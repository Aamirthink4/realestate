<!-- Start Navigation -->
<div class="header header-transparent change-logo">
    <div class="container">
        <nav id="navigation" class="navigation navigation-landscape">
            <div class="nav-header">
                <a class="nav-brand static-logo" href="{{ route('frontend.home') }}"><img
                        src="{{ asset('frontend/img/logo-light.png') }}" class="logo" alt="" /></a>
                <a class="nav-brand fixed-logo" href="#"><img src="{{ asset('frontend/img/logo.png') }}"
                        class="logo" alt="" /></a>
                <div class="nav-toggle"></div>
            </div>
            <div class="nav-menus-wrapper" style="transition-property: none;">
                <ul class="nav-menu">

                    <li class="activ"><a href="{{ route('frontend.home') }}">Home
                            <!-- <span class="submenu-indicator"></span> -->
                        </a>

                    </li>
                    <li>
                        <a href="{{ route('frontend.home') }}">About <span class="submenu-indicator"></span></a>
                          <ul class="nav-dropdown">
                         <li>
                              <a href="{{ route('frontend.about') }}">About Us</a>
                                         </li>
                                     <li>
                                      <a href="{{ route('frontend.mission') }}">Mission & Vision</a>
                                     </li>
                                    </ul>
                                </li>

                    <li><a href="{{ route('frontend.listings') }}">Listings
                            <!-- <span class="submenu-indicator"></span> -->
                        </a>

                    </li>

                    <li><a href="{{ route('frontend.properties.index') }}">Property
                            <!-- <span class="submenu-indicator"></span> -->
                        </a>

                    </li>


                    <li><a href="{{ route('frontend.contact') }}">Contact
                            <!-- <span class="submenu-indicator"></span> -->
                        </a>

                    </li>

                </ul>

                <ul class="nav-menu nav-menu-social align-to-right">

                    <!-- <li>
                        <a href="#" class="alio_green" data-bs-toggle="modal" data-bs-target="#login">
                            <i class="fas fa-sign-in-alt me-1"></i><span class="dn-lg">Sign In</span>
                        </a>
                    </li> -->

                    <!-- <li>
                        <a href="{{ route('customer.login') }}" class="alio_green">
                            <i class="fas fa-sign-in-alt me-1"></i>
                            <span class="dn-lg">Sign In</span>
                        </a>
                    </li> -->

                    <!-- <li class="add-listing">
                        <a href="submit-property.html" class="bg-danger">
                            <i class="fas fa-plus-circle me-1"></i>Add Property
                        </a>
                    </li> -->
                    <li class="add-listing">
                        <a href="{{ route('property.create') }}" class="bg-danger">
                            <i class="fas fa-plus-circle me-1"></i> Post Property
                        </a>
                    </li>

                    <li class="usrmenu-item">
                        <a href="#" class="usrmenu-link">
                            <i class="fas fa-user-circle"></i>
                        </a>

                        <div class="usrmenu-dropdown bg-white">
                            <a href="{{ route('login') }}" class="usrmenu-title">  LOGIN / REGISTER </a>

                            <ul class="usrmenu-list bg-white">
                                <li><a href="{{ route('my.activity', ['tab' => 'recent']) }}">My Activity</a></li>

                                <li><a href="{{ route('my.activity', ['tab' => 'recent']) }}">Recently Searched</a>
                                </li>

                                <li><a href="{{ route('my.activity', ['tab' => 'viewed']) }}">Recently Viewed</a></li>

                                <li><a href="{{ route('my.activity', ['tab' => 'shortlisted']) }}">Shortlisted</a></li>

                                <li><a href="{{ route('my.activity', ['tab' => 'contacted']) }}">Contacted</a></li>
                                @if (auth('customer')->check())
                                    <li><a href="{{ route('modifyprofile.edit') }}">Modify Profile</a></li>
                                @endif
                                 @if (auth('customer')->check())
                                    <li><a href="{{ route('forgot') }}">Forgot Password</a></li>
                                @endif
                            </ul>

                            <!-- <div class="usrmenu-post bg-white">
                                Post Property <span>FREE</span>
                            </div> -->
                        </div>
                    </li>



                    @guest('customer')
                        {{-- customer logged out --}}
                        <li>
                            <a href="{{ route('customer.login') }}" class="alio_green">
                                <i class="fas fa-sign-in-alt me-1"></i>
                                <span class="dn-lg">Sign In</span>
                            </a>
                        </li>
                    @endguest

                    @auth('customer')
                        {{-- customer logged in --}}
                        <li class="dropdown">
                            <a href="#" class="alio_green">
                                <i class="fas fa-user me-1"></i>
                                <span class="dn-lg">
                                    {{ auth('customer')->user()->name ?? 'My Account' }}
                                </span>
                            </a>

                            <ul class="nav-dropdown">
                                <li>
                                    <a href="{{ route('customer.dashboard') }}">Dashboard</a>
                                </li>

                                <li>
                                    <a href="{{ route('customer.logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>

                                    <form id="logout-form" action="{{ route('customer.logout') }}" method="POST"
                                        style="display:none;">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </nav>
    </div>
</div>
<!-- End Navigation -->
