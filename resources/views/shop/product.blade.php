@extends('layouts.shop')
@section('title', $product->name)
@section('description', $product->description)
@section('content')
    <article class="section section--page product">
        <div class="gallery" data-gallery>
            <ul class="gallery__track" tabindex="0" aria-label="Toote pildid" data-track>
                @forelse ($product->images as $image)
                    <li>@include('partials.product-image', ['alt' => $product->name.', pilt '.$loop->iteration, 'sizes' => '(min-width: 1200px) 640px, (min-width: 768px) 47vw, 100vw', 'eager' => $loop->first])</li>
                @empty
                    <li>@include('partials.product-image', ['image' => null])</li>
                @endforelse
            </ul>
            @if ($product->images->count() > 1)
                <div class="gallery__thumbs" data-thumbs>
                    @foreach ($product->images as $image)
                        <button type="button" aria-label="Näita pilti {{ $loop->iteration }}" @if ($loop->first) aria-current="true" @endif>@include('partials.product-image', ['alt' => '', 'sizes' => '120px'])</button>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="product__info">
            <p class="muted">{{ $product->brand->name }} · {{ $product->category->name }}</p>
            <h1 class="title">{{ $product->name }}</h1>
            <p class="price price--large">{{ number_format($product->price, 2, ',', ' ') }} €</p>
            <p>{{ $product->description }}</p>
            @include('partials.add-to-cart')
        </div>
    </article>
@endsection
