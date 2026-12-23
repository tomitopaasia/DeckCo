@extends('layouts.shop')
@section('title', 'Avaleht')
@section('content')
    <section>
        <h1>Laud alla, linn ette.</h1>
        <p>Rulad, varuosad ja tänavariided ühest poest.</p>
        <a class="button" href="{{ route('products.index') }}">Vaata tooteid</a>
    </section>
    <section>
        <h2>Meist</h2>
        <p>Deck Co. on väike rulapood Tallinnas. Aitame valida esimese laua ja paneme selle sulle kokku.</p>
    </section>
    <section>
        <h2>Uusimad tooted</h2>
        <div class="grid">@each('partials.product-card', $newest, 'product')</div>
    </section>
    <section>
        <h2>Üritused</h2>
        <table>
            <thead><tr><th>Aeg</th><th>Üritus</th><th>Koht</th></tr></thead>
            <tbody>
                <tr><td>16. jaanuar, 12.00</td><td>Algajate tund</td><td>Deck Co. pood</td></tr>
                <tr><td>30. jaanuar, 18.00</td><td>Rulavideote õhtu</td><td>Deck Co. pood</td></tr>
                <tr><td>13. veebruar, 13.00</td><td>Parima triki võistlus</td><td>Sisepark</td></tr>
            </tbody>
        </table>
    </section>
    <section>
        <h2>Populaarsed</h2>
        <div class="slider" tabindex="0" role="group" aria-label="Populaarsed tooted">@each('partials.product-card', $popular, 'product')</div>
    </section>
@endsection
