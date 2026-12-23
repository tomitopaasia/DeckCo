<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Deck Co. on rula- ja tänavariiete pood Tallinnas.')">
    <title>@yield('title') – Deck Co.</title>
    {{-- Ajutine välimus. III mooduli kujundus tuleb siia asemele. --}}
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
<header>
    <a class="logo" href="{{ route('home') }}">Deck Co.</a>
    <nav aria-label="Peamenüü">
        <a href="{{ route('home') }}">Avaleht</a>
        <a href="{{ route('products.index') }}">Tooted</a>
        @if (Route::has('contact.create'))
            <a href="{{ route('contact.create') }}">Kontakt</a>
        @endif
        @if (Route::has('cart.index'))
            <a href="{{ route('cart.index') }}">Ostukorv ({{ app(\App\Support\Cart::class)->count() }})</a>
        @endif
    </nav>
</header>
<main>
    @if (session('status'))
        <p class="status" role="status">{{ session('status') }}</p>
    @endif
    @yield('content')
</main>
<footer>
    <p>Deck Co., Näidise 8, Tallinn · tere@deckco.example · E–R 11–19, L 11–16</p>
</footer>
</body>
</html>
