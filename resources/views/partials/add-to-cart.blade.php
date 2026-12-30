<form method="post" action="{{ route('cart.store', $product) }}" class="buy">
    @csrf
    <fieldset>
        <legend>Suurus</legend>
        <div class="sizes">
            @foreach ($product->sizes as $size)
                <label><input type="radio" name="size" value="{{ $size }}" required @checked(old('size') === $size || count($product->sizes) === 1)><span>{{ $size }}</span></label>
            @endforeach
        </div>
        @error('size') <p class="error">{{ $message }}</p> @enderror
    </fieldset>
    <div class="field field--short">
        <label for="quantity">Kogus</label>
        <input id="quantity" name="quantity" type="number" min="1" max="{{ \App\Support\Cart::MAX_QUANTITY }}" value="{{ old('quantity', 1) }}" required>
        @error('quantity') <p class="error">{{ $message }}</p> @enderror
    </div>
    <button class="button">Lisa ostukorvi</button>
    @if (session('status'))
        <p class="status" role="status">{{ session('status') }} <a href="{{ route('cart.index') }}">Vaata ostukorvi</a></p>
    @endif
</form>
