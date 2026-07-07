<div class="header header-light">
	<div class="container">
		<nav id="navigation" class="navigation navigation-landscape">
			<div class="nav-header">
				<a class="nav-brand" href="{{ route('frontend.home') }}">
					<img src="{{ asset('frontend/img/logo.png') }}" class="logo" alt="" />
				</a>
				<div class="nav-toggle"></div>
				<div class="mobile_nav">
					<ul>
						<li class="_my_prt_list"><a href="#"><span>2</span>My List</a></li>
						<li><a href="#" data-bs-toggle="modal" data-bs-target="#login"><i class="fas fa-user-circle fa-lg"></i></a></li>
					</ul>
				</div>
			</div>
			<div class="nav-menus-wrapper" style="transition-property: none;">
				<ul class="nav-menu">

					<li class="active"><a href="{{ route('frontend.home') }}">Home<span class="submenu-indicator"></span></a>
						<!-- <ul class="nav-dropdown nav-submenu">
										<li><a href="index.html">Home 1</a></li>
										<li><a href="home-2.html">Home 2</a></li>
										<li><a href="home-3.html">Home 3</a></li>
										<li><a href="home-4.html">Home 4</a></li>
										<li><a href="home-5.html">Home 5</a></li>
										<li><a href="home-6.html">Home 6</a></li>
										<li><a href="home-7.html">Home 7</a></li>
										<li><a href="map.html">Map Home</a></li>
									</ul> -->
					</li>

					<li><a href="{{ route('customer.listing') }}">Listings<span class="submenu-indicator"></span></a>
						<!-- <ul class="nav-dropdown nav-submenu">
										<li><a href="#">Listing Grid<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="grid-layout-with-sidebar.html">Grid Style 1</a></li>
												<li><a href="grid-layout-2.html">Grid Style 2</a></li>
												<li><a href="grid-layout-3.html">Grid Style 3</a></li>
											</ul>
										</li>
										<li><a href="#">Listing List<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="list-layout-with-sidebar.html">List Style 1</a></li>
												<li><a href="list-layout-with-map-2.html">List Style 2</a></li>
											</ul>
										</li>
										<li><a href="#">Listing Map<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="half-map.html">Half Map</a></li>
												<li><a href="half-map-2.html">Half Map 2</a></li>
												<li><a href="classical-layout-with-map.html">Classical With Sidebar</a></li>
												<li><a href="list-layout-with-map.html">List Sidebar Map</a></li>
												<li><a href="grid-layout-with-map.html">Grid Sidebar Map</a></li>
											</ul>
										</li>
										<li><a href="#">Agents View<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="agents.html">Agent Grid Style</a></li>
												<li><a href="agents-2.html">Agent Grid 2</a></li>
												<li><a href="agent-page.html">Agent Detail Page</a></li>
											</ul>
										</li>
										<li><a href="#">Agency View<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="agencies.html">Agency Grid Style</a></li>
												<li><a href="agency-page.html">Agency Detail Page</a></li>
											</ul>
										</li>
									</ul> -->
					</li>

					<li><a href="{{ route('customer.properties') }}">Property<span class="submenu-indicator"></span></a>
						<!-- <ul class="nav-dropdown nav-submenu">
										<li class=""><a href="#">User Admin<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="dashboard.html">User Dashboard</a></li>
												<li><a href="my-profile.html">My Profile</a></li>
												<li><a href="my-property.html">My Property</a></li>
												<li><a href="messages.html">Messages</a></li>
												<li><a href="bookmark-list.html">Bookmark Property</a></li>
												<li><a href="submit-property.html">Submit Property</a></li>
											</ul>
										</li>
										<li><a href="#">Single Property<span class="submenu-indicator"></span></a>
											<ul class="nav-dropdown nav-submenu">
												<li><a href="single-property-1.html">Single Property 1</a></li>
												<li><a href="single-property-2.html">Single Property 2</a></li>
												<li><a href="single-property-3.html">Single Property 3</a></li>
												<li><a href="single-property-4.html">Single Property 4</a></li>
											</ul>
										</li>
										<li><a href="compare-property.html">Compare Property</a></li>
									</ul> -->
					</li>

					<!-- <li><a href="#">Pages<span class="submenu-indicator"></span></a>
						<ul class="nav-dropdown nav-submenu">
										<li><a href="blog.html">Blog Style</a></li>
										<li><a href="about-us.html">About Us</a></li>
										<li><a href="pricing.html">Pricing</a></li>
										<li><a href="404.html">404 Page</a></li>
										<li><a href="checkout.html">Checkout</a></li>
										<li><a href="contact.html">Contact</a></li>
										<li><a href="component.html">Elements</a></li>
										<li><a href="privacy.html">Privacy Policy</a></li>
										<li><a href="faq.html">FAQs</a></li>
									</ul>
					</li> -->

				</ul>

				<ul class="nav-menu nav-menu-social align-to-right">

					<li class="add-listing">
						<a href="{{ route('property.create') }}" class="bg-danger">
							<i class="fas fa-plus-circle me-1"></i> Post Property
						</a>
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

								<form id="logout-form"
									action="{{ route('customer.logout') }}"
									method="POST"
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