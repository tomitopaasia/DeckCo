<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') – Deck Co. admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@auth
    <header>
        <strong>Deck Co. admin</strong>
        <nav aria-label="Admini menüü">
            <a href="{{ route('admin.products.index') }}">Tooted</a>
            @if (Route::has('admin.messages.index'))
                <a href="{{ route('admin.messages.index') }}">Sõnumid</a>
            @endif
            @if (Route::has('admin.orders.index'))
                <a href="{{ route('admin.orders.index') }}">Tellimused</a>
            @endif
        </nav>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="plain">Logi välja</button>
        </form>
    </header>
@endauth
<main>
    <h1>@yield('title')</h1>
    @if (session('status'))
        <p class="status" role="status">{{ session('status') }}</p>
    @endif
    @yield('content')
</main>
</body>
</html>
