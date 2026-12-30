{{-- Logo pannakse faili public/logo.svg. Seni on selle asemel nimi. --}}
@if (file_exists(public_path('logo.svg')))<img src="{{ asset('logo.svg') }}" alt="Deck Co." width="160" height="48">@else{{ 'Deck Co.' }}@endif
