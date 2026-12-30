@extends('layouts.shop')
@section('title', 'Ostukorv')
@section('content')
    @php($euro = fn ($sum) => number_format($sum, 2, ',', ' ').' €')
    <section class="section section--page">
        <h1 class="title">Ostukorv</h1>
        @if ($lines->isEmpty())
            <div class="empty">
                <p>Ostukorv on tühi.</p>
                <a class="button" href="{{ route('products.index') }}">Vaata tooteid</a>
            </div>
        @else
            <div class="checkout">
                <div>
                    @error('quantity') <p class="error">{{ $message }}</p> @enderror
                    <ul class="lines">
                        @foreach ($lines as $key => $line)
                            <li>
                                @include('partials.product-image', ['image' => $line->product->images->first(), 'alt' => '', 'sizes' => '120px'])
                                <div class="line__info">
                                    <h2><a href="{{ route('products.show', $line->product) }}">{{ $line->product->name }}</a></h2>
                                    <p class="muted">Suurus {{ $line->size }}</p>
                                    <div class="line__row">
                                        <form method="post" action="{{ route('cart.update', $key) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input name="quantity" type="number" min="1" max="{{ \App\Support\Cart::MAX_QUANTITY }}" value="{{ $line->quantity }}" aria-label="Kogus: {{ $line->product->name }}" required data-quantity>
                                            <noscript><button class="link-button">Muuda</button></noscript>
                                        </form>
                                        <form method="post" action="{{ route('cart.destroy', $key) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="link-button" aria-label="Eemalda {{ $line->product->name }}">Eemalda</button>
                                        </form>
                                        <p class="price">{{ $euro($line->sum) }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <form method="post" action="{{ route('orders.store') }}" class="order" data-order data-validate data-subtotal-value="{{ $subtotal }}">
                    @csrf
                    @php($selected = old('delivery_method', 'automaat'))
                    @php($cost = $delivery[$selected]['price'] ?? 0)
                    <h2>Tarneandmed</h2>
                    @include('partials.field', ['name' => 'name', 'label' => 'Nimi', 'max' => 100, 'autocomplete' => 'name'])
                    @include('partials.field', ['name' => 'email', 'label' => 'E-post', 'type' => 'email', 'autocomplete' => 'email'])
                    @include('partials.field', ['name' => 'phone', 'label' => 'Telefon', 'type' => 'tel', 'autocomplete' => 'tel'])
                    <fieldset class="delivery">
                        <legend>Tarneviis</legend>
                        @foreach ($delivery as $value => $method)
                            <label><input type="radio" name="delivery_method" value="{{ $value }}" data-cost="{{ $method['price'] }}" required @checked($selected === $value || ($loop->first && ! isset($delivery[$selected])))> {{ $method['name'] }}, {{ $euro($method['price']) }}</label>
                        @endforeach
                        @error('delivery_method') <p class="error">{{ $message }}</p> @enderror
                    </fieldset>
                    <div data-address>@include('partials.field', ['name' => 'address', 'label' => 'Pakiautomaadi nimi', 'required' => false])</div>
                    <dl class="totals">
                        <div><dt>Vahesumma</dt><dd data-subtotal>{{ $euro($subtotal) }}</dd></div>
                        <div><dt>Tarne</dt><dd data-delivery>{{ $euro($cost) }}</dd></div>
                        <div class="totals__sum"><dt>Kokku</dt><dd data-total>{{ $euro($subtotal + $cost) }}</dd></div>
                    </dl>
                    <button class="button">Esita tellimus</button>
                </form>
            </div>
        @endif
    </section>
@endsection
