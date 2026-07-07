@extends('frontend.layouts.master')

@section('content')

    <div class="container mt-5">

        <div class="row">

            <!-- SIDEBAR -->

            <div class="col-md-3">

                <ul class="list-group">

                    <li class="list-group-item active side-btn" data-tab="recent">
                        Recent Searches
                    </li>

                    <li class="list-group-item side-btn" data-tab="viewed">
                        Viewed
                    </li>

                    <li class="list-group-item side-btn" data-tab="shortlisted">
                        Shortlisted
                    </li>

                    <li class="list-group-item side-btn" data-tab="contacted">
                        Contacted
                    </li>

                </ul>

            </div>


            <!-- CONTENT -->

            <div class="col-md-9">

                <div class="tab-content">

                    <!-- RECENT -->

                    <div class="tab-content active" id="recent">

                        @if ($recent->count())
                            @foreach ($recent as $search)
                                <div class="card p-3 mb-2">
                                    <a href="{{ $search->search_url }}">
                                        {{ $search->search_url }}
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <p>No Recent Searches</p>
                        @endif

                    </div>


                    <!-- VIEWED -->

                    {{-- <div class="tab-pane" id="viewed">

                        <h4>Viewed Properties</h4>

                        @if ($viewed->count())
                            @foreach ($viewed as $view)
                                <div class="card mb-2 p-3">
                                    {{ $view->property->title }}
                                </div>
                            @endforeach
                        @else
                            <p>No Viewed Properties</p>
                        @endif

                    </div>


                    <!-- SHORTLISTED -->

                    <div class="tab-pane" id="shortlisted">

                        <h4>Shortlisted</h4>

                        @if ($shortlisted->count())
                            @foreach ($shortlisted as $item)
                                <div class="card mb-2 p-3">
                                    {{ $item->property->title }}
                                </div>
                            @endforeach
                        @else
                            <p>No Shortlisted</p>
                        @endif

                    </div>


                    <!-- CONTACTED -->

                    <div class="tab-pane" id="contacted">

                        <h4>Contacted</h4>

                        @if ($contacted->count())
                            @foreach ($contacted as $item)
                                <div class="card mb-2 p-3">
                                    {{ $item->property->title }}
                                </div>
                            @endforeach
                        @else
                            <p>No Contacted</p>
                        @endif

                    </div> --}}


                </div>

            </div>

        </div>

    </div>

@endsection
<script>
    document.querySelectorAll(".side-btn").forEach(btn => {

        btn.addEventListener("click", function() {

            let tab = this.getAttribute("data-tab");

            document.querySelectorAll(".tab-pane").forEach(el => {
                el.classList.remove("active");
            });

            document.getElementById(tab).classList.add("active");

            document.querySelectorAll(".side-btn").forEach(el => {
                el.classList.remove("active");
            });

            this.classList.add("active");

        });

    });
</script>
