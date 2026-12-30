<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') – Deck Co.</title>
    <meta name="description" content="@yield('description', 'Deck Co. on rula- ja tänavariiete pood Tallinnas: lauad, rattad, teljed, riided ja jalatsid.')">
    <meta name="theme-color" content="#161314">
    <link rel="icon" href="{{ file_exists(public_path('favicon.svg')) ? asset('favicon.svg') : 'data:,' }}">
    <link rel="preload" href="{{ asset('fontid/archivo-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @stack('head')
    @vite(['resources/css/main.scss', 'resources/js/app.js'])
</head>
<body>
<a class="skip" href="#sisu">Liigu sisu juurde</a>
<header class="header">
    <a class="logo" href="{{ route('home') }}">@include('partials.logo')</a>
    <nav class="nav" id="menuu" aria-label="Peamenüü">
        <ul>
            @foreach (['home' => 'Avaleht', 'products.index' => 'Tooted', 'contact.create' => 'Kontakt'] as $name => $label)
                <li><a href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a></li>
            @endforeach
        </ul>
    </nav>
    <a class="cart-link" href="{{ route('cart.index') }}" @if (request()->routeIs('cart.index')) aria-current="page" @endif>Ostukorv ({{ app(\App\Support\Cart::class)->count() }})</a>
    <button class="menu-button" type="button" aria-expanded="false" aria-controls="menuu" data-menu>Menüü</button>
</header>
<main id="sisu">
    @if (session('status') && ! request()->routeIs('products.show'))
        <div class="notice"><p class="status" role="status">{{ session('status') }}</p></div>
    @endif
    @yield('content')
</main>
<footer class="footer">
    <div class="footer__brand">
        <p class="logo">@include('partials.logo')</p>
        <p>Näidise 8, Tallinn</p>
    </div>
    <div>
        <h2>Avatud</h2>
        <p>E–R 11–19<br>L 11–16</p>
    </div>
    <div>
        <h2>Kirjuta</h2>
        <p><a href="mailto:tere@deckco.example">tere@deckco.example</a></p>
    </div>
    <div>
        <h2>Abi</h2>
        <p><a href="{{ route('contact.create') }}">Tarne ja tagastus</a><br><a href="https://www.instagram.com/" rel="noopener">Instagram</a></p>
    </div>
</footer>
</body>
</html>
