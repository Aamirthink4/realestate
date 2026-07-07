@extends('frontend.layouts.master')

@section('title', 'My Properties')

@section('content')

<style>
  .listing-name {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .gray-simple {
    background: #f7f9fc;
  }

  .property-listing {
    width: 100%;
    height: 100%;
  }
</style>

{{-- PAGE TITLE --}}
<section class="gray-simple pt-5 pb-4">
  <div class="container">
    <div class="row align-items-center">

      {{-- LEFT : TITLE --}}
      <div class="col-lg-8 col-md-8">
        <div class="sec-heading">
          <h2 class="mb-1">My Properties</h2>
          <p class="mb-0">Manage and track all properties posted by you</p>
        </div>
      </div>

      {{-- RIGHT : SUCCESS MESSAGE --}}
      <div class="col-lg-4 col-md-4 text-end">
        @if(session('success'))
        <span id="successMsg" class="badge bg-success px-3 py-2">
          {{ session('success') }}
        </span>

        <script>
          setTimeout(() => {
            document.getElementById('successMsg')?.remove();
          }, 3000);
        </script>
        @endif
      </div>

    </div>
  </div>
</section>

{{-- PROPERTY LIST --}}
<section class="gray-simple pb-5">
  <div class="container">

    <div class="row g-4">

      @forelse($properties as $property)

      <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 property-card" id="property-{{ $property->id }}">
        <div class="property-listing property-2 h-100">

          {{-- IMAGE --}}
          <a href="{{ route('customer.property.details', $property->slug) }}">
            <div class="listing-img-wrapper">

              <div class="_exlio_125">
                {{ ucfirst($property->property_purpose) }}
              </div>

              @php
              $images = is_array($property->images) ? $property->images : json_decode($property->images, true);
              $img = $images[0] ?? null;
              @endphp

              <img
                src="{{ $img ? asset('storage/properties/'.$img) : asset('frontend/img/no-image.png') }}"
                class="img-fluid"
                alt="{{ $property->title }}">

            </div>
          </a>

          {{-- DETAILS --}}
          <div class="listing-detail-wrapper">
            <div class="listing-short-detail-wrap">

              <div class="_card_list_flex mb-2">
                <div class="_card_flex_01">
                  @if(!in_array($property->property_type, ['plot','commercial']))
                  <span class="_list_blickes _netork">
                    {{ $property->bedrooms }} Beds
                  </span>
                  @endif

                  <span class="_list_blickes types">
                    {{ ucfirst($property->property_type) }}
                  </span>
                </div>

                <div class="_card_flex_last">
                  @if($property->status == 0)
                  <span class="badge bg-warning">Pending</span>
                  @elseif($property->status == 1)
                  <span class="badge bg-success">Live</span>
                  @else
                  <span class="badge bg-danger">Rejected</span>
                  @endif
                </div>
              </div>

              <h4 class="listing-name" title="{{ $property->title }}">
                {{ $property->title }}
              </h4>

              <p class="text-muted mb-2">
                {{ $property->seller_city }},
                {{ $property->seller_locality }}
              </p>
            </div>
          </div>

          {{-- FEATURES --}}
          <div class="price-features-wrapper">
            <div class="list-fx-features">

              @if(!in_array($property->property_type, ['plot','commercial']))
              <div class="listing-card-info-icon">
                <img src="{{ asset('frontend/img/bed.svg') }}" width="15">
                {{ $property->bedrooms }} Beds
              </div>

              <div class="listing-card-info-icon">
                <img src="{{ asset('frontend/img/bathtub.svg') }}" width="15">
                {{ $property->bathrooms }} Bath
              </div>
              @endif

              <div class="listing-card-info-icon">
                <img src="{{ asset('frontend/img/move.svg') }}" width="15">
                {{ $property->area_size }} {{ $property->area_unit }}
              </div>

            </div>
          </div>

          {{-- FOOTER --}}
          <div class="listing-detail-footer d-flex justify-content-between align-items-center">
            <h6 class="listing-card-info-price mb-0">
              ₹{{ number_format($property->price) }}
            </h6>

            <!-- <div class="d-flex gap-2">
              <a href="{{ route('customer.property.details', $property->slug) }}" class="btn btn-sm btn-outline-primary">
                View
              </a>
              <a href="{{ route('customer.property.edit', $property->id) }}" class="btn btn-sm btn-outline-success">Edit</a>
              <button type="button"
                class="btn btn-sm btn-outline-danger delete-property"
                data-id="{{ $property->id }}">
                Delete
              </button>
            </div> -->
          </div>

        </div>
      </div>

      @empty

      {{-- EMPTY STATE --}}
      <div class="col-12">
        <div class="text-center p-5 bg-white rounded">
          <h4>No Property Posted Yet</h4>
          <p class="text-muted">Start by posting your first property</p>
          <a href="{{ route('property.create') }}" class="btn btn-danger">
            Post Property
          </a>
        </div>
      </div>

      @endforelse

    </div>

    {{-- PAGINATION --}}
    @if($properties->hasPages())
    <div class="row">
      <div class="col-12 d-flex justify-content-center mt-4">
        {{ $properties->links('pagination::bootstrap-5') }}
      </div>
    </div>
    @endif

  </div>
</section>

@push('scripts')
<script>
  $(document).on('click', '.delete-property', function() {

    let id = $(this).data('id');

    Swal.fire({
      position: 'top',
      icon: 'warning',
      title: 'Delete Property?',
      text: 'This property will be permanently deleted.',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Yes, Delete',
      cancelButtonText: 'Cancel',
      showClass: {
        popup: 'animate__animated animate__slideInDown'
      },
      hideClass: {
        popup: 'animate__animated animate__slideOutUp'
      }
    }).then((result) => {

      if (result.isConfirmed) {

        $.ajax({
          url: "{{ url('/customer/property') }}/" + id,
          type: "DELETE",

          success: function(res) {

            if (res.status) {

              $('#property-' + id).fadeOut(300, function() {
                $(this).remove();
              });

              Swal.fire({
                position: 'top',
                icon: 'success',
                title: 'Deleted!',
                text: 'Property successfully deleted.',
                timer: 2000,
                showConfirmButton: false,
                showClass: {
                  popup: 'animate__animated animate__slideInDown'
                },
                hideClass: {
                  popup: 'animate__animated animate__slideOutUp'
                }
              });
            }
          },
          error: function() {
            Swal.fire({
              position: 'top',
              icon: 'error',
              title: 'Error!',
              text: 'Something went wrong. Please try again.',
              confirmButtonColor: '#d33',
              showClass: {
                popup: 'animate__animated animate__slideInDown'
              },
              hideClass: {
                popup: 'animate__animated animate__slideOutUp'
              }
            });
          }
        });

      }

    });

  });
</script>
@endpush

@endsection