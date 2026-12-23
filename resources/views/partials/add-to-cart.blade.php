<form method="post" action="{{ route('cart.store', $product) }}" class="form">
    @csrf
    <fieldset>
        <legend><strong>Suurus</strong></legend>
        @foreach ($product->sizes as $size)
            <label><input type="radio" name="size" value="{{ $size }}" required @checked(old('size') === $size || count($product->sizes) === 1)> {{ $size }}</label>
        @endforeach
    </fieldset>
    @error('size') <p class="error">{{ $message }}</p> @enderror
    <div><label for="quantity">Kogus</label><input id="quantity" name="quantity" type="number" min="1" max="{{ \App\Support\Cart::MAX_QUANTITY }}" value="{{ old('quantity', 1) }}" required></div>
    @error('quantity') <p class="error">{{ $message }}</p> @enderror
    <div><button>Lisa ostukorvi</button></div>
</form>
