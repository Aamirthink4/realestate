@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')

<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>Cart page</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== CART PART START ======-->

@php $subtotal = 0; @endphp

<section id="cart-part" class="comman-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cart-table table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Description</th>
                                <th>Model</th>
                                <th>Edit</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if(count($cart) > 0)
                            @foreach($cart as $item)
                            @php
                            $total = $item['price'] * $item['qty'];
                            $subtotal += $total;
                            @endphp

                            <tr id="cart-row-{{ $item['id'] }}">
                                <td>
                                    <img src="{{ asset('storage/'.$item['image']) }}" width="80">
                                </td>

                                <td style="text-align:left;">
                                    <h6>{{ $item['name'] }}</h6>
                                    <p>Product-{{ $item['id'] }}</p>
                                </td>

                                <td>Product-{{ $item['id'] }}</td>

                                <td>
                                    <!-- <a href="{{ route('web.cart.remove',$item['id']) }}">
                                    <i class="fa fa-trash-o"></i>
                                </a> -->
                                    <button type="button"
                                        class="remove-item"
                                        data-id="{{ $item['id'] }}">
                                        <i class="fa fa-trash-o"></i>
                                    </button>
                                </td>

                                <td class="item-td">

                                    <button type="button" class="qty-btn minus" data-id="{{ $item['id'] }}">−</button>

                                    <input type="number"
                                        class="qty-input"
                                        data-id="{{ $item['id'] }}"
                                        value="{{ $item['qty'] }}"
                                        min="1">

                                    <button type="button" class="qty-btn plus" data-id="{{ $item['id'] }}">+</button>

                                </td>

                                <td>₹{{ number_format($item['price'],2) }}</td>

                                <td>
                                    ₹<span id="item-total-{{ $item['id'] }}">
                                        {{ number_format($total,2) }}
                                    </span>
                                </td>
                            </tr>

                            @endforeach
                            @else
                            <tr>
                                <td colspan="7" class="text-center">Cart is empty</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="cart-total text-right mt-10 mb-10">
                    <p>
                        Subtotal ₹<span id="cart-subtotal">{{ number_format($subtotal,2) }}</span>
                    </p>
                    <p>
                        Grand Total ₹<span id="cart-grand">{{ number_format($subtotal,2) }}</span>
                    </p>
                </div>
                <div class="cart-btn">
                    <div class="btn-left">
                        <a href="{{ session('last_product_url', route('home')) }}">CONTINUE SHOPPING</a>
                    </div>
                    <div class="btn-right">
                        <a href="{{ route('web.checkout') }}">PROCED TO CHECKOUT</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--====== CART PART ENDS ======-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    function updateCart(id, qty) {
        $.ajax({
            url: "{{ route('web.cart.ajaxUpdate') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                qty: qty
            },
            success: function(res) {
                $('#item-total-' + id).text(res.itemTotal);
                $('#cart-subtotal').text(res.subtotal);
                $('#cart-grand').text(res.subtotal);
                $('#cart-count').text(res.cartCount);
            }
        });
    }

    // PLUS BUTTON
    $(document).on('click', '.plus', function() {
        let id = $(this).data('id');
        let input = $('.qty-input[data-id="' + id + '"]');
        let qty = parseInt(input.val()) + 1;

        input.val(qty);
        updateCart(id, qty);
    });

    // MINUS BUTTON
    $(document).on('click', '.minus', function() {
        let id = $(this).data('id');
        let input = $('.qty-input[data-id="' + id + '"]');
        let qty = parseInt(input.val()) - 1;

        if (qty < 1) return;

        input.val(qty);
        updateCart(id, qty);
    });

    // MANUAL INPUT CHANGE
    $(document).on('change', '.qty-input', function() {
        let id = $(this).data('id');
        let qty = parseInt($(this).val());

        if (qty < 1 || isNaN(qty)) qty = 1;

        $(this).val(qty);
        updateCart(id, qty);
    });
</script>

<script>
    $(document).on('click', '.remove-item', function() {
        let id = $(this).data('id');

        if (!confirm('Remove this item from cart?')) return;

        $.ajax({
            url: "{{ route('web.cart.ajaxRemove') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id
            },
            success: function(res) {

                // Remove row
                $('#cart-row-' + id).remove();

                // Update totals
                $('#cart-subtotal').text(res.subtotal);
                $('#cart-grand').text(res.subtotal);
                $('#cart-count').text(res.cartCount);

                // If cart empty
                if (res.cartCount === 0) {
                    $('tbody').html(
                        '<tr><td colspan="7" class="text-center">Cart is empty</td></tr>'
                    );
                }
            }
        });
    });
</script>




@endsection