@extends('layouts.shop')
@section('title', 'Ostukorv')
@section('content')
    <h1>Ostukorv</h1>
    @if ($lines->isEmpty())
        <p>Ostukorv on tühi.</p>
        <a class="button" href="{{ route('products.index') }}">Vaata tooteid</a>
    @else
        <div class="table">
            <table>
                <thead><tr><th>Toode</th><th>Suurus</th><th>Kogus</th><th>Summa</th><th>Tegevus</th></tr></thead>
                <tbody>
                @foreach ($lines as $key => $line)
                    <tr>
                        <td><a href="{{ route('products.show', $line->product) }}">{{ $line->product->name }}</a></td>
                        <td>{{ $line->size }}</td>
                        <td>
                            <form method="post" action="{{ route('cart.update', $key) }}">
                                @csrf
                                @method('PATCH')
                                <input name="quantity" type="number" min="1" max="{{ \App\Support\Cart::MAX_QUANTITY }}" value="{{ $line->quantity }}" aria-label="Kogus: {{ $line->product->name }}" required>
                                <button>Muuda</button>
                            </form>
                        </td>
                        <td>{{ number_format($line->sum, 2, ',', ' ') }} €</td>
                        <td>
                            <form method="post" action="{{ route('cart.destroy', $key) }}">
                                @csrf
                                @method('DELETE')
                                <button aria-label="Eemalda {{ $line->product->name }}">Eemalda</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @error('quantity') <p class="error">{{ $message }}</p> @enderror
        <p class="price">Vahesumma: {{ number_format($subtotal, 2, ',', ' ') }} €</p>

        <h2>Tarneandmed</h2>
        <form method="post" action="{{ route('orders.store') }}" class="form">
            @csrf
            <div><label for="name">Nimi</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="100"></div>
            @error('name') <p class="error">{{ $message }}</p> @enderror
            <div><label for="email">E-post</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <div><label for="phone">Telefon</label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required></div>
            @error('phone') <p class="error">{{ $message }}</p> @enderror
            <fieldset>
                <legend><strong>Tarneviis</strong></legend>
                @foreach ($delivery as $value => $method)
                    <label><input type="radio" name="delivery_method" value="{{ $value }}" required @checked(old('delivery_method', 'automaat') === $value)>
                        {{ $method['name'] }}, {{ number_format($method['price'], 2, ',', ' ') }} € (kokku {{ number_format($subtotal + $method['price'], 2, ',', ' ') }} €)</label>
                @endforeach
            </fieldset>
            @error('delivery_method') <p class="error">{{ $message }}</p> @enderror
            <div><label for="address">Pakiautomaadi nimi (kui valisid pakiautomaadi)</label><input id="address" name="address" value="{{ old('address') }}" maxlength="255"></div>
            @error('address') <p class="error">{{ $message }}</p> @enderror
            <div><button>Esita tellimus</button></div>
        </form>
    @endif
@endsection
