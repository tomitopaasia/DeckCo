@extends('layouts.admin')
@section('title', 'Logi sisse')
@section('content')
    <form method="post" action="{{ route('login.store') }}" class="narrow">
        @csrf
        <label for="email">E-post</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label for="password">Parool</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <button>Logi sisse</button>
    </form>
@endsection
