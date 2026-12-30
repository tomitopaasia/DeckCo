@extends('layouts.shop')
@section('title', 'Tooted')
@section('description', 'Rulalauad, komplektid, rattad, teljed, riided ja jalatsid. Vali kategooria, brändi või hinna järgi.')
@section('content')
    <section class="section section--page">
        <h1 class="title">Tooted</h1>
        <form method="get" action="{{ route('products.index') }}" class="filters" data-filters>
            <div class="field"><label for="otsi">Otsi</label><input id="otsi" name="otsi" type="search" maxlength="100" value="{{ $filters['otsi'] ?? '' }}"></div>
            @foreach (['kategooria' => ['Kategooria', $categories], 'brand' => ['Bränd', $brands]] as $name => [$label, $options])
                <div class="field">
                    <label for="{{ $name }}">{{ $label }}</label>
                    <select id="{{ $name }}" name="{{ $name }}">
                        <option value="">Kõik</option>
                        @foreach ($options as $option)
                            <option value="{{ $option->id }}" @selected(($filters[$name] ?? null) == $option->id)>{{ $option->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div class="field"><label for="max_hind">Hind kuni (€)</label><input id="max_hind" name="max_hind" type="number" min="0" step="0.01" inputmode="decimal" value="{{ $filters['max_hind'] ?? '' }}"></div>
            <div class="field">
                <label for="jarjesta">Järjesta</label>
                <select id="jarjesta" name="jarjesta">
                    @foreach (['uued' => 'Uuemad enne', 'odavad' => 'Odavamad enne', 'kallid' => 'Kallimad enne'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['jarjesta'] ?? 'uued') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="button">Näita</button>
        </form>

        <h2 class="visually-hidden">Tulemused: {{ $products->total() }}</h2>
        @if ($products->isEmpty())
            <div class="empty">
                <p>Selliste filtritega tooteid pole.</p>
                <a class="button" href="{{ route('products.index') }}">Eemalda filtrid</a>
            </div>
        @else
            <ul class="grid">@each('partials.product-card', $products, 'product')</ul>
            {{ $products->links('partials.pagination') }}
        @endif
    </section>
@endsection
