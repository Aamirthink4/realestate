@extends('layouts.app')

@section('title', 'Home | Nectar Pure')

@section('content')

<!--====== PAGE BANNER PART START ======-->

<section id="page-banner" class="pt-200 pb-150 bg_covers" style="background-image: url({{asset('assets/images/breadcrum.webp') }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content">
                    <h1>Checkout</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE BANNER PART ENDS ======-->

<!--====== CHECKOUT PART START ======-->

<section id="checkout-part" class="pb-30">
    <div class="container">
        <form method="POST" action="{{ route('web.checkout.place') }}">
            @csrf

            <div class="checkout-box">
                <h5>Select Delivery Address</h5>

                <div class="address-grid">

                    {{-- Add Address Card (hidden initially) --}}

                    <div
                        class="address-card add-address-card d-none toggle-address"
                        id="addAddressCard">
                        <div class="add-address-inner">
                            <span class="plus-icon">+</span>
                            <span>Add address</span>
                        </div>
                    </div>
                    {{-- Saved Addresses --}}
                    @foreach($addresses as $address)
                    <label class="address-card toggle-address {{ !$address->is_default ? 'd-none' : '' }}">

                        <input type="radio"
                            name="address_id"
                            value="{{ $address->id }}"
                            {{ $address->is_default ? 'checked' : '' }}>

                        <div class="address-box">
                            <strong>{{ $address->name }}</strong><br>
                            {{ $address->address }}<br>
                            {{ $address->city }}, {{ $address->state }} - {{ $address->postal_code }}<br>
                            Phone: {{ $address->phone }}

                            @if($address->is_default)
                            <span class="badge">Default</span>
                            @endif

                            <div class="address-actions mt-10">
                                <a href="javascript:void(0)"
                                    onclick="openEditModal({{ $address }})">
                                    Edit
                                </a>
                                |
                                <a href="javascript:void(0)"
                                    class="text-danger delete-address"
                                    data-id="{{ $address->id }}">
                                    Remove
                                </a>
                                |
                                <span class="default-text">
                                    @if($address->is_default)
                                    <strong class="text-success">Default Address</strong>
                                    @else
                                    <span class="text-muted">Set as Default</span>
                                    @endif
                                </span>

                            </div>
                        </div>
                    </label>

                    @endforeach

                </div>




                <div class="address-actions-row">
                    <button type="button" id="showAllBtn" class="btn-link theme-btn style-one">
                        + Add New Address
                    </button>
                </div>

            </div>

            <hr>

            <div class="checkout-box">
                <h5>Order Summary</h5>

                <table class="order-summary-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td class="text-center">{{ $item['qty'] }}</td>
                            <td class="text-right">
                                ₹{{ number_format($item['price'] * $item['qty'], 2) }}
                            </td>
                        </tr>
                        @endforeach
                        <tr class="order-total-row">
                            <td colspan="2"><strong>Order Total</strong></td>
                            <td class="text-right">
                                <strong>₹{{ number_format($subtotal, 2) }}</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>

            <div class="text-center mt-20">
                <button type="submit" class="main-btn theme-btn style-two">Place Order</button>
            </div>

        </form>



    </div>
    </div>
</section>
<!-- Add Address Modal -->

<div id="addressModal" class="address-modal d-none">
    <div class="address-modal-overlay"></div>

    <div class="address-modal-content">
        <button type="button" class="modal-close" id="closeAddressModal">×</button>

        <h5 style="margin-bottom:5px;">Add New Address</h5>

        <input type="text" name="new_name" id='name' placeholder="Full Name" class="form-control mb-10">
        <input type="text" name="new_phone" id='phone' placeholder="Phone" class="form-control mb-10">
        <input type="text" name="new_address" id='address' placeholder="Address" class="form-control mb-10">
        <input type="text" name="new_city" id='city' placeholder="City" class="form-control mb-10">
        <input type="text" name="new_state" id='state' placeholder="State" class="form-control mb-10">
        <input type="text" name="new_postal_code" id='postal_code' placeholder="Postal Code" class="form-control mb-10">

        <label class="d-block mt-10">
            <input type="checkbox" name="new_is_default" id="new_is_default" value="1">
            Set as default
        </label>

        <button type="button" class="main-btn mt-15 w-100 theme-btn style-two" id="saveAddressBtn">
            Save Address
        </button>
    </div>
</div>

<!-- Edit Address Modal -->
<div id="editAddressModal" class="modal-overlay">
    <div class="modal-box">
        <span class="close-modal" onclick="closeEditModal()">×</span>

        <h4>Edit Address</h4>
        <form method="POST" id="editAddressForm">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" id="edit_id">

            <input type="text" name="name" id="edit_name" required>
            <input type="text" name="phone" id="edit_phone" required>
            <input type="text" name="address" id="edit_address" required>
            <input type="text" name="city" id="edit_city" required>
            <input type="text" name="state" id="edit_state" required>
            <input type="text" name="postal_code" id="edit_postal_code" required>

            <!-- <label>
                <input type="checkbox" name="is_default" id="edit_is_default">
                Set as default
            </label> -->

            <button type="submit" class="main-btn mt-10 theme-btn style-two">Update Address</button>
        </form>
    </div>
</div>




<!--====== CHECKOUT PART ENDS ======-->


<script>
    document.getElementById('showAllBtn').addEventListener('click', function() {

        const toggleItems = document.querySelectorAll('.toggle-address');
        const isCollapsed = toggleItems[0].classList.contains('d-none');

        toggleItems.forEach(el => {
            el.classList.toggle('d-none');
        });

        this.textContent = isCollapsed ?
            'Hide addresses' :
            '+ Add New Address';
    });

    document.addEventListener('DOMContentLoaded', function() {

        const addCard = document.getElementById('addAddressCard');
        const modal = document.getElementById('addressModal');
        const closeBtn = document.getElementById('closeAddressModal');

        addCard.addEventListener('click', function() {
            modal.classList.remove('d-none');
            document.body.style.overflow = 'hidden';

            // unselect existing addresses
            document.querySelectorAll('input[name="address_id"]').forEach(r => r.checked = false);
        });

        closeBtn.addEventListener('click', closeModal);
        modal.querySelector('.address-modal-overlay').addEventListener('click', closeModal);

        function closeModal() {
            modal.classList.add('d-none');
            document.body.style.overflow = '';
        }

        document.getElementById('saveAddressBtn').addEventListener('click', closeModal);
    });

    document.getElementById('saveAddressBtn').addEventListener('click', function() {

        fetch("{{ route('customer.address.store') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    name: document.getElementById('name').value,
                    phone: document.getElementById('phone').value,
                    address: document.getElementById('address').value,
                    city: document.getElementById('city').value,
                    state: document.getElementById('state').value,
                    postal_code: document.getElementById('postal_code').value,
                    new_is_default: document.getElementById('new_is_default').checked ? 1 : 0
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // reload checkout to show new address
                }
            });
    });

    function openAddModal() {
        document.getElementById('addAddressModal').style.display = 'flex';
    }

    function closeAddModal() {
        document.getElementById('addAddressModal').style.display = 'none';
    }

    function openEditModal(address) {

        document.getElementById('edit_id').value = address.id;
        document.getElementById('edit_name').value = address.name;
        document.getElementById('edit_phone').value = address.phone;
        document.getElementById('edit_address').value = address.address;
        document.getElementById('edit_city').value = address.city;
        document.getElementById('edit_state').value = address.state;
        document.getElementById('edit_postal_code').value = address.postal_code;
        // document.getElementById('edit_is_default').checked = address.is_default == 1;

        // ✅ Correct
        document.getElementById('editAddressForm').action =
            `/customer/address/${address.id}`;

        document.getElementById('editAddressModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editAddressModal').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('input[name="address_id"]').forEach(radio => {

            radio.addEventListener('change', function() {

                fetch("{{ route('customer.address.setDefault') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            address_id: this.value
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = "{{ route('web.checkout') }}";
                        }
                    });

            });

        });

    });

    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.delete-address').forEach(btn => {

            btn.addEventListener('click', function(e) {
                e.preventDefault();

                if (!confirm('Remove this address?')) return;

                fetch("{{ route('customer.address.delete') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            address_id: this.dataset.id
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            });

        });

    });
</script>


@endsection