@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')


<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">


    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>{{ $product->name }}</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->
@if(session('success'))
<div class="alert alert-success text-center">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger text-center">
    {{ session('error') }}
</div>
@endif


<!--====== PRODUCTS DETAILS PART START ======-->

<section id="products-details-part" class="comman-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">

                <div class="products-viwe">
                    @foreach($product->images as $image)
                    <div class="singel-slied">
                        <img src="{{ asset('storage/'.$image->image) }}" alt="">
                    </div>
                    @endforeach
                </div>

                <div class="products-thum">
                    @foreach($product->images as $image)
                    <div class="singel-thum">
                        <img src="{{ asset('storage/'.$image->image) }}" alt="">
                    </div>
                    @endforeach
                </div>

            </div>

            <div class="col-lg-5">
                <div class="products-details pt-30">
                    <div class="title">
                        <h3>{{ $product->name }}</h3>
                    </div>
                    <ul class="rating pt-25">
                        @for($i=1; $i<=5; $i++)
                            <li><i class="fa fa-star"></i></li>
                            @endfor
                    </ul>
                    <div class="review pt-10 pb-10">
                        <p>Interested : 05</p>
                        <p>564 Reviews(S)</p>
                    </div>
                    <div class="price pt-15">
                        <h3> ₹{{ $product->price }}
                            @if($product->discount)
                            <span><del>₹{{ $product->discount }}</del></span>
                            @endif
                        </h3>
                    </div>
                    <div class="Desciption pt-20">
                        <h6>Short Description:</h6>
                        <p style="text-align: justify;">
                            {!! $product->short_description !!}
                        </p>
                    </div>
                    <!-- <div class="quanty-availability pt-25">
                        <div class="quanty">
                            <p>Qty:</p>
                            <div class="qty">
                                <input type="number"
                                    id="product-qty"
                                    value="1"
                                    min="1"
                                    max="{{ $product->quantity }}"
                                    {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                            </div>
                        </div>
                        <div class="availability">
                            <p>Availability :</p>
                            <p>
                                @if($product->quantity > 0)
                                IN STOCK
                                @else
                                OUT OF STOCK
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="products-add pt-30">
                        <div class="products-add pt-30">
                            <button type="button"
                                id="add-to-cart-btn"
                                class="main-btn"
                                data-id="{{ $product->id }}">
                                Add to Cart
                            </button>
                        </div>

                    </div> -->

                    <button
                        class="btn theme-btn style-two buy-now-btn mt-2"
                        data-product="{{ $product->name }}"
                        data-id="{{ $product->id }}">
                        Buy Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PRODUCTS DETAILS PART ENDS ======-->

<!--====== PRODUCTS TAB PART START ======-->

<section id="Product-tab" class="">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="Product-tab">
                    <ul class="nav" id="myTab" role="tablist">
                        <li>
                            <a class="active" id="description-tab" data-toggle="tab" href="#description" role="tab" aria-controls="description" aria-selected="true">description</a>
                        </li>
                        <li>
                            <a id="comments-tab" data-toggle="tab" href="#comments" role="tab" aria-controls="comments" aria-selected="false">comments</a>
                        </li>
                        <li>
                            <a id="review-tab" data-toggle="tab" href="#review" role="tab" aria-controls="review" aria-selected="false">review</a>
                        </li>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="description">
                            <div class="Product-tab-cont">
                                {!! $product->long_description ?? $product->description !!}
                            </div>
                        </div>

                        <div class="tab-pane fade" id="comments" role="tabpanel">
                            <div class="Product-tab-cont">

                                {{-- COMMENTS LIST --}}
                                <div id="comment-list">
                                    @forelse($comments as $comment)
                                    <div class="singel-comment mb-30">
                                        <div class="cont">
                                            <h6>{{ $comment->name }}</h6>
                                            <p>{{ $comment->comment }}</p>
                                            <small>
                                                <i class="fa fa-clock-o"></i>
                                                {{ $comment->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                    @empty
                                    <p id="no-comments">No comments yet.</p>
                                    @endforelse
                                </div>

                                {{-- COMMENT FORM --}}
                                <div class="comment-form mt-40">
                                    <h3>Write a comment</h3>
                                    <form id="comment-form">
                                        @csrf

                                        <div class="form-box mb-20">
                                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                        </div>

                                        <div class="form-box mb-20">
                                            <textarea name="comment" class="form-control" rows="4" placeholder="Your Comment" required></textarea>
                                        </div>


                                        <button type="submit" class="main-btn theme-btn style-two"> Submit Comment</button>
                                    </form>

                                </div>

                            </div>
                        </div>

                        <div class="tab-pane fade" id="review" role="tabpanel" aria-labelledby="review-tab">
                            <div class="Product-tab-cont">
                                <div id="review-list">
                                    @forelse($reviews as $review)
                                    <div class="singel-review mb-30">
                                        <div class="review-head">
                                            <h6>{{ $review->name }}</h6>
                                            <span class="date">{{ $review->created_at->format('M d - Y') }}</span>
                                        </div>

                                        <p>{{ $review->review }}</p>

                                        <div class="rating">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="fa fa-star {{ $i <= $review->rating ? 'active' : '' }}"></i>
                                                @endfor
                                                <span>/ {{ $review->rating }} Star</span>
                                        </div>
                                    </div>
                                    @empty
                                    <p id="no-reviews">No reviews yet.</p>
                                    @endforelse
                                </div>

                                <div class="reviwe-form mt-25">
                                    <h3>Write a review</h3>
                                    <form id="review-form">
                                        @csrf

                                        <div class="form-box mb-20">
                                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                        </div>

                                        <div class="form-box mb-20">
                                            <textarea name="review" class="form-control" rows="4" placeholder="Your Review" required></textarea>
                                        </div>

                                        <div class="rating-box mb-20">
                                            <span>Rating</span>
                                            <span class="rating-text">Bad</span>

                                            <div class="star-rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fa fa-star rating-star" data-value="{{ $i }}"></i>
                                                    @endfor
                                            </div>

                                            <span class="rating-text">Good</span>

                                            <input type="hidden" name="rating" id="rating-value" required>
                                        </div>

                                        <button type="submit" class="main-btn theme-btn style-one">Continue</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Buy Now Modal -->
<div class="modal fade p-0" id="buyNowModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Buy Now</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form method="POST" action="{{ route('buy.now.submit') }}">
                @csrf

                <div class="modal-body">

                    <input type="hidden" name="product_id" id="product_id">

                    <div class="form-group">
                        <label>Product</label>
                        <input type="text" class="form-control" id="product_name" readonly>
                    </div>

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Pin Code</label>
                        <input type="text" name="pincode" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn theme-btn style-one">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
    $(document).on('click', '.buy-now-btn', function() {

        let productName = $(this).data('product');
        let productId = $(this).data('id');

        $('#product_name').val(productName);
        $('#product_id').val(productId);

        $('#buyNowModal').modal('show');
    });
</script>


<!--====== PRODUCTS TAB PART ENDS ======-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- <script>
    $('#add-to-cart-btn').on('click', function() {

        let productId = $(this).data('id');
        let qty = parseInt($('#product-qty').val());

        if (qty < 1 || isNaN(qty)) qty = 1;

        $.ajax({
            url: "{{ route('web.cart.ajaxAdd') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: productId,
                qty: qty
            },
            success: function(res) {
                if (res.success) {
                    $('#cart-count').text(res.cartCount);


                }
            }
        });
    });
</script> -->
<script>
    $('#comment-form').on('submit', function(e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        $.ajax({
            url: "{{ route('web.product.comment.store', $product->id) }}",
            method: "POST",
            data: formData,
            success: function(res) {
                if (res.success) {

                    // Remove "No comments yet"
                    $('#no-comments').remove();

                    // Append new comment
                    $('#comment-list').prepend(`
                    <div class="singel-comment mb-30">
                        <div class="cont">
                            <h6>${res.data.name}</h6>
                            <p>${res.data.comment}</p>
                            <small>
                                <i class="fa fa-clock-o"></i>
                                ${res.data.time}
                            </small>
                        </div>
                    </div>
                `);

                    // Reset form
                    form.trigger('reset');
                }
            },
            error: function(xhr) {
                alert('Please fill all fields correctly.');
            }
        });
    });
</script>
<script>
    $('#review-form').on('submit', function(e) {
        e.preventDefault();

        if (!$('#rating-value').val()) {
            alert('Please select rating');
            return;
        }

        $.ajax({
            url: "{{ route('web.product.review.store', $product->id) }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(res) {

                $('#no-reviews').remove();

                let stars = '';
                for (let i = 1; i <= 5; i++) {
                    stars += `<i class="fa fa-star ${i <= res.data.rating ? 'active' : ''}"></i>`;
                }

                $('#review-list').prepend(`
                <div class="singel-review mb-30">
                    <div class="review-head">
                        <h6>${res.data.name}</h6>
                        <span class="date">${res.data.time}</span>
                    </div>
                    <p>${res.data.review}</p>
                    <div class="rating">
                        ${stars}
                        <span>/ ${res.data.rating} Star</span>
                    </div>
                </div>
            `);

                $('#review-form')[0].reset();
                $('.rating-star').removeClass('active');
                $('#rating-value').val('');
            }
        });
    });
</script>
<script>
    let selectedRating = 0;

    $('.rating-star').on('click', function() {
        selectedRating = $(this).data('value');
        $('#rating-value').val(selectedRating);

        $('.rating-star').removeClass('active');

        $('.rating-star').each(function() {
            if ($(this).data('value') <= selectedRating) {
                $(this).addClass('active');
            }
        });
    });
</script>

@endsection