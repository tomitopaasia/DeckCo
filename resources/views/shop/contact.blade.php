@extends('layouts.shop')
@section('title', 'Kontakt')
@section('content')
    <h1>Kontakt</h1>
    <form method="post" action="{{ route('contact.store') }}" class="form">
        @csrf
        <div><label for="name">Nimi</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="100"></div>
        @error('name') <p class="error">{{ $message }}</p> @enderror
        <div><label for="email">E-post</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
        @error('email') <p class="error">{{ $message }}</p> @enderror
        <div><label for="message">Sõnum</label><textarea id="message" name="message" rows="6" required maxlength="3000">{{ old('message') }}</textarea></div>
        @error('message') <p class="error">{{ $message }}</p> @enderror
        <div><button>Saada sõnum</button></div>
    </form>
@endsection
