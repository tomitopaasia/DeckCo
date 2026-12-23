@extends('layouts.shop')
@section('title', $product->name)
@section('description', $product->description)
@section('content')
    <div class="slider" tabindex="0" role="group" aria-label="Toote pildid">
        @forelse ($product->images as $image)
            <img src="{{ $image->url() }}" alt="{{ $product->name }}, pilt {{ $loop->iteration }}" width="400" height="500">
        @empty
            <div class="no-image" aria-hidden="true"></div>
        @endforelse
    </div>
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->brand->name }} · {{ $product->category->name }}</p>
    <p class="price">{{ number_format($product->price, 2, ',', ' ') }} €</p>
    <p>{{ $product->description }}</p>
    @includeWhen(Route::has('cart.store'), 'partials.add-to-cart')
@endsection
