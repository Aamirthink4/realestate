

<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- <div class="page-banner-content">
                    <h1>Recent Activity</h1>
                </div> -->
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

<h2>My Activity</h2>

<a href="{{ route('my.activity', ['activeTab' => 'SEARCHED']) }}">Recently Searched</a>

<a href="{{ route('my.activity', ['activeTab' => 'VIEWED']) }}">Recently Viewed</a>

<a href="{{ route('my.activity', ['activeTab' => 'SHORTLISTED']) }}">Shortlisted</a>

<a href="{{ route('my.activity', ['activeTab' => 'CONTACTED']) }}">Contacted</a>

<hr>

