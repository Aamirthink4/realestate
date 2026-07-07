<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ asset('assets/images/realstate.webp') }}" alt="Logo" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light"></span>
        </a>
    </div>
    <!--end::Sidebar Brand-->

    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">

            @php
                $webRoutes = [
                    'admin.customer-order-forms',
                    'admin.customers.*',
                    'admin.customer-orders.*',
                    'admin.product-services.*',
                    'admin.products.*',
                    'admin.banners.*',
                    'admin.about-us.*',
                    'admin.testimonials.*',
                    'admin.why-choose-us.*',
                    'admin.blogs.*',
                    'admin.service-areas.*',
                    'admin.client-reviews.*',
                    'admin.contacts.*',
                    'admin.social-settings.*',
                ];
            @endphp

            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                data-accordion="false">

                <li class="nav-header">Real State Admin Panel</li>

                <!-- ================= WEB MODULE ================= -->
                <li class="nav-item {{ request()->routeIs($webRoutes) ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs($webRoutes) ? 'active' : '' }}">
                        <i class="nav-icon bi bi-table"></i>
                        <p>
                            Masters
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>

                    <!-- <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.customer-order-forms') }}"
                               class="nav-link {{ request()->routeIs('admin.customer-order-forms') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Customer Orders Form</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.customers.index') }}"
                               class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Customers</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.customer-orders.index') }}"
                               class="nav-link {{ request()->routeIs('admin.customer-orders.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Customer Orders</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.product-services.index') }}"
                               class="nav-link {{ request()->routeIs('admin.product-services.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Product Services</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.country.index') }}"
                               class="nav-link {{ request()->routeIs('admin.country.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Countries</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.states.index') }}"
                               class="nav-link {{ request()->routeIs('admin.states.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>States</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.cities.index') }}"
                               class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Cities</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.areas.index') }}"
                               class="nav-link {{ request()->routeIs('admin.areas.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Area</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.properties.index') }}"
                               class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Properties</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.property-images.index') }}"
                               class="nav-link {{ request()->routeIs('admin.property-images.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Property Images</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.property-videos.index') }}"
                               class="nav-link {{ request()->routeIs('admin.property-videos.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Property Videos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.amenities.index') }}"
                               class="nav-link {{ request()->routeIs('admin.amenities.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Amenities</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}"
                               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Products</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.banners.index') }}"
                               class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Banners</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.about-us.index') }}"
                               class="nav-link {{ request()->routeIs('admin.about-us.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>About Us</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.testimonials.index') }}"
                               class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Testimonials</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.why-choose-us.index') }}"
                               class="nav-link {{ request()->routeIs('admin.why-choose-us.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Why Choose Us</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.blogs.index') }}"
                               class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Blogs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.service-areas.index') }}"
                               class="nav-link {{ request()->routeIs('admin.service-areas.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Service Area</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.client-reviews.index') }}"
                               class="nav-link {{ request()->routeIs('admin.client-reviews.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Client Review</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.contacts.index') }}"
                               class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Contact</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.social-settings.edit') }}"
                               class="nav-link {{ request()->routeIs('admin.social-settings.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Social Setting</p>
                            </a>
                        </li>

                    </ul>
                </li>
            </ul> -->


                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('admin.country.index') }}"
                                class="nav-link {{ request()->routeIs('admin.country.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-globe text-primary"></i>
                                <p>Countries</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.states.index') }}"
                                class="nav-link {{ request()->routeIs('admin.states.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-map text-success"></i>
                                <p>States</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.cities.index') }}"
                                class="nav-link {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-building text-warning"></i>
                                <p>Cities</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.areas.index') }}"
                                class="nav-link {{ request()->routeIs('admin.areas.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-geo-alt text-danger"></i>
                                <p>Area</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.properties.index') }}"
                                class="nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-house-door text-info"></i>
                                <p>Properties</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.seller.properties') }}"
                                class="nav-link {{ request()->routeIs('admin.seller.properties*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-house-door text-info"></i>
                                <p>Seller Properties</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.property-leads.index') }}"
                                class="nav-link {{ request()->routeIs('admin.property-leads.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-house-door text-info"></i>
                                <p>Property Leads</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.property-images.index') }}"
                                class="nav-link {{ request()->routeIs('admin.property-images.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-images text-purple"></i>
                                <p>Property Images</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.property-videos.index') }}"
                                class="nav-link {{ request()->routeIs('admin.property-videos.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-camera-video text-pink"></i>
                                <p>Property Videos</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.amenities.index') }}"
                                class="nav-link {{ request()->routeIs('admin.amenities.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-list-check text-success"></i>
                                <p>Amenities</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.userplans.index') }}"
                                class="nav-link {{ request()->routeIs('admin.userplans.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-house-door text-info"></i>
                                <p>Plans</p>
                            </a>
                        </li>

                        <!-- <li class="nav-item">
        <a href="{{ route('admin.products.index') }}"
           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="nav-icon bi bi-box-seam text-warning"></i>
            <p>Products</p>
        </a>
    </li> -->

                        <li class="nav-item">
                            <a href="{{ route('admin.banners.index') }}"
                                class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-image text-info"></i>
                                <p>Banners</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.about-us.index') }}"
                                class="nav-link {{ request()->routeIs('admin.about-us.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-info-circle text-secondary"></i>
                                <p>About Us</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.blogs.index') }}"
                                class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-journal-text text-primary"></i>
                                <p>Blogs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.testimonials.index') }}"
                                class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-journal-text text-primary"></i>
                                <p>Testimonials</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.contacts.index') }}"
                                class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-journal-text text-primary"></i>
                                <p>Contact</p>
                            </a>
                        </li>

                    </ul>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="collapse" href="#userActivityMenu">
                        <i class="fa fa-users"></i>
                        <span>User Activity</span>
                    </a>

                    <div class="collapse" id="userActivityMenu">
                        <ul class="nav flex-column ms-3">

                            <li>
                                <a href="{{ route('admin.activity.recent') }}" class="nav-link">
                                    Recent Searches
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('admin.activity.viewed') }}" class="nav-link">
                                    Viewed Properties
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('admin.activity.shortlisted') }}" class="nav-link">
                                    Shortlisted
                                </a>
                            </li>

                            {{-- <li>
                                <a href="{{ route('admin.activity.contacted') }}" class="nav-link">
                                    Contacted
                                </a>
                            </li> --}}

                        </ul>
                    </div>
                </li>


        </nav>
    </div>
    <!--end::Sidebar Wrapper-->

</aside>
<!--end::Sidebar-->
