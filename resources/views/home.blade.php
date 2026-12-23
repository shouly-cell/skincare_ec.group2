@extends('layouts.app')
@section('title', __('Home'))
@section('content')
<div class="hero hero-banner text-center mb-5" style="background-image: linear-gradient(rgba(40, 25, 25, .58), rgba(40, 25, 25, .58)), url('{{ asset('images/hero.jpg') }}')">
    <div class="hero-copy">
        <h1 class="fw-light">
            <span><b>{{ __('Care for your skin today') }}</b></span>
            <b>{{ __('create beauty for tomorrow') }}</b>
        </h1>
        <p class="hero-subtitle">{{ __('Discover skincare products that are perfect for you at April Store.') }}</p>
    </div>
    {{-- <div class="hero-actions">
        <a href="{{ route('quiz.show') }}" class="btn btn-brand btn-lg">{{ __('Skin quiz') }}</a>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-lg">{{ __('Shop all') }}</a>
    </div> --}}
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    @foreach($categories as $c)
        <a class="btn btn-outline-secondary btn-sm rounded-pill" href="{{ route('shop.index', ['category' => $c->slug]) }}">{{ __($c->name) }}</a>
    @endforeach
</div>

<h4 class="mb-3">{{ __('New arrivals') }}</h4>
<div class="row g-4">
    @foreach($products as $product)
        <div class="col-6 col-md-3">@include('partials.product-card')</div>
    @endforeach
</div>
@endsection
