@extends('layouts.admin')
@section('title', 'Sõnumid')
@section('content')
    <div class="table">
        <table>
            <thead><tr><th>Aeg</th><th>Saatja</th><th>Sõnum</th><th>Tegevused</th></tr></thead>
            <tbody>
            @forelse ($messages as $contact)
                <tr>
                    <td>{{ $contact->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $contact->name }}<br><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                    <td style="white-space: pre-line">{{ $contact->message }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.messages.destroy', $contact) }}" onsubmit="return confirm('Kas kustutada see sõnum?')">
                            @csrf
                            @method('DELETE')
                            <button class="plain">Kustuta</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Sõnumeid veel pole.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $messages->links('partials.pagination') }}
@endsection
