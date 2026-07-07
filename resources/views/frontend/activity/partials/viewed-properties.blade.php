@foreach ($viewed as $item)
    @include('frontend.activity.partials.viewed-properties-card', ['item' => $item])
@endforeach
