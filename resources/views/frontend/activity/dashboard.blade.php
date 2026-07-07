@extends('frontend.layouts.master')

@section('content')
    <style>
        .header.header-transparent.change-logo {
            background-color: #a70a29 !important;
        }

        .viewed-card {
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: .3s;
        }

        .viewed-card:hover {
            transform: translateY(-3px);
        }

        .viewed-img {
            position: relative;
        }

        .viewed-img img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .price-tag {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: #fff;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 600;
        }

        .viewed-content {
            padding: 12px;
        }

        .viewed-content h6 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .location {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }

        .posted {
            font-size: 12px;
            color: #999;
        }
    </style>
    <!-- TOP BAR -->
    <div class="topbar">

        <button id="menuBtn">☰</button>
        <h3>My Activity</h3>

    </div>


    <div class="dashboard">

        <!-- SIDEBAR -->
        <div class="sidebar" id="sidebar">

            <ul>
                <li class="side-btn active" data-tab="recent">Recent</li>
                <li class="side-btn" data-tab="viewed">Viewed</li>
                <li class="side-btn" data-tab="shortlisted">Shortlisted</li>
                <li class="side-btn" data-tab="contacted">Contacted</li>
            </ul>

        </div>


        <!-- CONTENT -->
        <div class="content">

            <!-- TABS -->
            <div class="dashboardtabs">

                <div class="tab active" data-tab="recent">
                    {{ $totalSearches }} Recent Searches
                </div>

                <div class="tab" data-tab="viewed">
                    {{ $viewed->count() }} Viewed
                </div>

                <div class="tab" data-tab="shortlisted">
                    {{ $shortlisted->count() }} Shortlisted
                </div>

                <div class="tab" data-tab="contacted">
                    {{ $contacted->count() }} Contacted
                </div>

            </div>


            <!-- CONTENT -->

            <div class="dashboardtab-content active" id="recent">

                @if ($groupedSearches->count())
                    @foreach ($groupedSearches as $date => $searches)
                        @php
                            $carbonDate = \Carbon\Carbon::parse($date);
                        @endphp

                        <h5 class="mt-4 mb-3">
                            @if ($carbonDate->isToday())
                                Today - {{ $carbonDate->format('l (d M Y)') }}
                            @elseif($carbonDate->isYesterday())
                                Yesterday - {{ $carbonDate->format('l (d M Y)') }}
                            @else
                                {{ $carbonDate->format('l (d M Y)') }}
                            @endif
                        </h5>

                        @foreach ($searches as $search)
                            <div class="card p-3 mb-2 d-flex justify-content-between align-items-center">

                                <a href="{{ $search['url'] }}#property-scroll" class="w-100 d-flex justify-content-between">

                                    <div>

                                        <strong>

                                            @if (!empty($search['bedrooms']))
                                                {{ $search['bedrooms'] }} BHK
                                            @endif

                                            {{ $search['property_type'] }}

                                        </strong>

                                        @if ($search['city'])
                                            in {{ $search['city'] }}
                                        @endif

                                        @if ($search['area'])
                                            , {{ $search['area'] }}
                                        @endif

                                        @if ($search['state'])
                                            , {{ $search['state'] }}
                                        @endif

                                    </div>

                                    <div>
                                        <i class="fa fa-angle-right"></i>
                                    </div>

                                </a>

                            </div>
                        @endforeach
                    @endforeach
                @else
                    <div class="empty">
                        <p>No Recent Searches</p>
                    </div>
                @endif

            </div>

            <div class="dashboardtab-content active" id="viewed">

                <h4 class="mb-2">Viewed Properties</h4>
                <p class="text-muted mb-4">Contact now to close the deal</p>

                <div class="row" id="viewed-container">

                    @foreach ($viewed as $item)
                        @include('frontend.activity.partials.viewed-properties-card', ['item' => $item])
                    @endforeach

                </div>

                @if ($totalViewed > 3)
                    <div class="text-center mt-3">
                        <button id="loadMoreViewed" class="btn btn-primary" data-offset="3">
                            Load More
                        </button>
                    </div>
                @endif

            </div>

            <div class="dashboardtab-content" id="shortlisted">

                <h4 class="mb-2">Shortlisted Properties</h4>

                <div class="row">
                    @forelse ($shortlisted as $item)
                        @include('frontend.activity.partials.viewed-properties-card', ['item' => $item])
                    @empty
                        <p>No Shortlisted Properties</p>
                    @endforelse
                </div>

            </div>

            <div class="dashboardtab-content" id="contacted">

                <h4 class="mb-2">Contacted Properties</h4>
                <p class="text-muted mb-4">Properties you have shown interest in</p>

                <div class="row">

                    @forelse ($contacted as $lead)
                        @if ($lead->property)
                            <div class="col-md-4 mb-3">

                                <a href="{{ route('frontend.property.details', $lead->property->slug) }}"
                                    class="text-decoration-none text-dark">

                                    <div class="viewed-card">

                                        {{-- IMAGE --}}
                                        <div class="viewed-img">
                                            <img src="{{ asset('storage/properties/' . $lead->property->first_image) }}">

                                            <div class="price-tag">
                                                ₹{{ number_format($lead->property->price) }}
                                            </div>
                                        </div>

                                        {{-- CONTENT --}}
                                        <div class="viewed-content">

                                            <h6>{{ $lead->property->title }}</h6>

                                            <div class="location">
                                                {{ $lead->property->address ?? '' }}
                                            </div>

                                            {{-- <div class="posted">
                                                Contacted on
                                                {{ \Carbon\Carbon::parse($lead->created_at)->format('d M Y') }}
                                            </div> --}}

                                        </div>

                                    </div>

                                </a>

                            </div>
                        @endif

                    @empty
                        <div class="col-12">
                            <p>No Contacted Properties</p>
                        </div>
                    @endforelse

                </div>

            </div>

        </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '#loadMoreViewed', function() {

            let button = $(this);
            let offset = button.data('offset');

            $.ajax({
                url: "{{ route('load.more.viewed') }}",
                type: "GET",
                data: {
                    offset: offset
                },
                success: function(data) {

                    if (data.trim() === '') {
                        button.hide();
                        return;
                    }

                    $('#viewed-container').append(data);

                    button.data('offset', offset + 3);

                }
            });

        });
    </script>

    <script>
        const dashboardtabs = document.querySelectorAll(".tab");
        const sideBtns = document.querySelectorAll(".side-btn");
        const contents = document.querySelectorAll(".dashboardtab-content");

        const menuBtn = document.getElementById("menuBtn");
        const sidebar = document.getElementById("sidebar");

        function getTabFromURL() {
            const params = new URLSearchParams(window.location.search);
            return params.get('tab');
        }

        document.addEventListener("DOMContentLoaded", function() {
            let tab = getTabFromURL();

            if (tab) {
                changeTab(tab);
            } else {
                changeTab('recent'); // default
            }
        });


        function changeTab(id) {

            contents.forEach(c => c.classList.remove("active"));
            dashboardtabs.forEach(t => t.classList.remove("active"));
            sideBtns.forEach(s => s.classList.remove("active"));

            document.getElementById(id).classList.add("active");

            document.querySelectorAll(`[data-tab="${id}"]`)
                .forEach(el => el.classList.add("active"));
        }


        dashboardtabs.forEach(tab => {
            tab.onclick = () => changeTab(tab.dataset.tab);
        });

        sideBtns.forEach(btn => {
            btn.onclick = () => changeTab(btn.dataset.tab);
        });



        menuBtn.onclick = () => {
            sidebar.classList.toggle("show");
        };
    </script>

@endsection
