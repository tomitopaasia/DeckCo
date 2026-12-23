@extends('layouts.admin')
@section('title', 'Tooted')
@section('content')
    <p><a class="button" href="{{ route('admin.products.create') }}">Lisa toode</a></p>
    <div class="table">
        <table>
            <thead><tr><th>Nimi</th><th>Kategooria</th><th>Bränd</th><th>Hind</th><th>Tegevused</th></tr></thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name }}</td>
                    <td>{{ $product->brand->name }}</td>
                    <td>{{ number_format($product->price, 2, ',', ' ') }} €</td>
                    <td class="actions">
                        <a href="{{ route('admin.products.edit', $product) }}">Muuda</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Kas kustutada see toode?')">
                            @csrf
                            @method('DELETE')
                            <button class="plain">Kustuta</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Tooteid veel pole.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links('partials.pagination') }}
@endsection
