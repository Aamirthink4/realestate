@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')


<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>{{ ($service->title) ?? '' }} </h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== PRODUTCT PAGE PART START ======-->

<div id="produtct-part" class="produtct-part pt-30 pb-30">
    <div class="container">
        {{-- <div class="row sort-area">
            <div class="col-lg-8">
                <div class="produtct-bar justify-content-lg-start justify-content-center ">
                    <div class="produtct">
                        <p>View as :</p>
                        <ul class="nav" id="myTab" role="tablist">
                            <li>
                                <a class="nav-item nav-link active" id="nav-grid-tab" data-toggle="tab" href="#nav-grid" role="tab" aria-controls="nav-grid" aria-selected="true">
                                    <i class="fa fa-th-large"></i>
                                </a>
                            </li>
                            <li>
                                <a class="nav-item nav-link" id="nav-list-tab" data-toggle="tab" href="#nav-list" role="tab" aria-controls="nav-list" aria-selected="false">
                                    <i class="fa fa-th-list"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="produtct">
                        <p>Sort by :</p>

                        <select onchange="if(this.value) window.location.href=this.value;">
                            <option value="">Select Service</option>

                            @foreach($productServices as $item)
                            <option
                                value="{{ route('productService', $item->slug) }}"
        {{ $item->id == $service->id ? 'selected' : '' }}>
        {{ $item->title }}
        </option>
        @endforeach
        </select>

        <i class="fa fa-caret-down"></i>
    </div>
    <div class="produtct">
        <p>Show :</p>
        <select name="select" id="number">
            <option>01</option>
            <option>02</option>
            <option>03</option>
            <option>04</option>
            <option>05</option>
            <option>06</option>
            <option>07</option>
            <option>08</option>
            <option>09</option>
            <option>10</option>
            <option>11</option>
        </select>
        <i class="fa fa-caret-down"></i>
    </div>
</div>
</div>
<div class="col-lg-4">
    <nav class="produtct-next ">
        <ul class="pagination justify-content-lg-end justify-content-center">
            <li><a class="page-link" href="#"><i class="fa fa-angle-left"></i></a></li>
            <li><a class="page-link active" href="#">1</a></li>
            <li><a class="page-link" href="#">2</a></li>
            <li><a class="page-link" href="#">3</a></li>
            <li><a class="page-link" href="#"><i class="fa fa-angle-right"></i></a></li>
        </ul>
    </nav>
</div>
</div> --}}
<!-- produtct-bar -->

<div class="row">
    <div class="col-lg-12">
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-grid" role="tabpanel" aria-labelledby="nav-grid-tab">
                <div class="row">
                    @forelse($products as $product)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="singel-products text-center mt-30 product-box">
                            <div class="products-image">
                                @if($product->productfirstImage)
                                <img src="{{ asset('storage/'.$product->productfirstImage->image) }}"
                                    alt="{{ $product->name }}">
                                @endif
                                {{-- <div class="products-cart">
                                            <a href="javascript:void(0);" class="add-to-cart-btn" data-id="{{ $product->id }}" data-qty="1">
                                <i class="fa fa-shopping-cart"></i> Add to cart
                                </a>
                            </div> --}}

                        </div>
                        <a href="{{ route('web.product.details', $product->slug) }}" class="box-link">
                            <div class="products-contant">
                                <span>
                                    ₹{{ $product->price }}
                                    @if($product->discount)
                                    <del>₹{{ $product->discount }}</del>
                                    @endif
                                </span>

                                <h6>{{ $product->name }}</h6>

                                <p>{!! Str::limit($product->short_description, 70) !!}</p>
                            </div>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p>No products found</p>
                </div>
                @endforelse
            </div>
        </div>
        <!-- products Grid-->

    </div>
</div>
</div>

<div class="product-bottom-content pt-30">
    <div class="row">
        <div class="col-12">
            <div class="custom_collection_content">

                {!! ($service->description) ?? '' !!}

            </div>
        </div>

    </div>
</div>
</div>
</div>
<!-- Add cart -->

<!-- <script>
$(document).on('click', '.add-to-cart-btn', function () {

    let productId = $(this).data('id');
    let qty = $(this).data('qty') ?? 1;

    $.ajax({
        url: "{{ route('web.cart.ajaxAdd') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: productId,
            qty: qty
        },
        success: function (res) {
            if (res.success) {
                $('#cart-count').text(res.cartCount);
            }
        }
    });
});
</script> -->


<!--====== PRODUTCT PAGE PART ENDS ======-->

@endsection