@extends('layouts.shop')
@section('title', 'Tooted')
@section('content')
    <h1>Tooted</h1>
    <form method="get" action="{{ route('products.index') }}" class="filters">
        <div><label for="otsi">Otsi</label><input id="otsi" name="otsi" type="search" value="{{ $filters['otsi'] ?? '' }}"></div>
        <div><label for="kategooria">Kategooria</label>
            <select id="kategooria" name="kategooria">
                <option value="">Kõik</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['kategooria'] ?? null) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select></div>
        <div><label for="brand">Bränd</label>
            <select id="brand" name="brand">
                <option value="">Kõik</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(($filters['brand'] ?? null) == $brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select></div>
        <div><label for="max_hind">Hind kuni (€)</label><input id="max_hind" name="max_hind" type="number" min="0" step="0.01" value="{{ $filters['max_hind'] ?? '' }}"></div>
        <div><label for="jarjesta">Järjesta</label>
            <select id="jarjesta" name="jarjesta">
                @foreach (['uued' => 'Uuemad enne', 'odavad' => 'Odavamad enne', 'kallid' => 'Kallimad enne'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['jarjesta'] ?? 'uued') === $value)>{{ $label }}</option>
                @endforeach
            </select></div>
        <button>Näita</button>
    </form>

    @if ($products->isEmpty())
        <p>Selliste filtritega tooteid pole.</p>
        <a class="button" href="{{ route('products.index') }}">Eemalda filtrid</a>
    @else
        <div class="grid">@each('partials.product-card', $products, 'product')</div>
        {{ $products->links('partials.pagination') }}
    @endif
@endsection
