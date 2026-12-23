<article class="card">
    <a href="{{ route('products.show', $product) }}">
        @if ($image = $product->images->first())
            <img src="{{ $image->url() }}" alt="" width="400" height="500" loading="lazy">
        @else
            <div class="no-image" aria-hidden="true"></div>
        @endif
        <h3>{{ $product->name }}</h3>
    </a>
    <p>{{ $product->brand->name }}</p>
    <p>{{ $product->description }}</p>
    <p class="price">{{ number_format($product->price, 2, ',', ' ') }} €</p>
</article>
