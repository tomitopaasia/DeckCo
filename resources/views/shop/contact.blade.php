@extends('layouts.shop')
@section('title', 'Kontakt')
@section('description', 'Kirjuta Deck Co. rulapoele või tule poodi: Näidise 8, Tallinn.')
@section('content')
    <div class="section section--page contact">
        <form method="post" action="{{ route('contact.store') }}" class="form" data-validate>
            @csrf
            <h1 class="title">Kirjuta meile</h1>
            @include('partials.field', ['name' => 'name', 'label' => 'Nimi', 'max' => 100, 'autocomplete' => 'name'])
            @include('partials.field', ['name' => 'email', 'label' => 'E-post', 'type' => 'email', 'autocomplete' => 'email'])
            @include('partials.field', ['name' => 'message', 'label' => 'Sõnum', 'type' => 'textarea', 'max' => 3000])
            <button class="button">Saada sõnum</button>
        </form>
        <dl class="details">
            <div><dt>Pood</dt><dd>Näidise 8, Tallinn</dd></div>
            <div><dt>Avatud</dt><dd>E–R 11–19<br>L 11–16</dd></div>
            <div><dt>E-post</dt><dd><a href="mailto:tere@deckco.example">tere@deckco.example</a></dd></div>
        </dl>
    </div>
@endsection
