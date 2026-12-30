<li class="card">
    <a href="{{ route('products.show', $product) }}">
        <picture>@include('partials.product-image', ['image' => $product->images->first(), 'alt' => '', 'sizes' => '(min-width: 1200px) 23vw, 45vw'])</picture>
        <span class="card__brand">{{ $product->brand->name }}</span>
        <h3>{{ $product->name }}</h3>
    </a>
    <p>{{ $product->description }}</p>
    <p class="price">{{ number_format($product->price, 2, ',', ' ') }} €</p>
</li>
