@extends('frontend.layouts.master')
@section('title', 'Choose Your Plan')
@section('content')

<div class="container mt-5">
    <h2 class="text-center mb-4">Choose Your Plan</h2>

    <div class="row">
        @foreach($plans as $plan)
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4 shadow-sm">
                <h4>{{ $plan->name }}</h4>
                <h2 class="my-3">₹{{ $plan->price }}</h2>
                <p>{{ $plan->property_limit }} Properties</p>
                <p>
                    @if($plan->duration_days)
                        {{ $plan->duration_days }} Days Validity
                    @else
                        Lifetime
                    @endif
                </p>

                <form action="{{ route('plans.buy', $plan->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-primary mt-3">
                        Buy Now
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
