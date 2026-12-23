@extends('layouts.admin')
@section('title', 'Tellimused')
@section('content')
    <div class="table">
        <table>
            <thead><tr><th>Nr</th><th>Aeg</th><th>Klient</th><th>Tarne</th><th>Tooted</th><th>Kokku</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $order->name }}<br>{{ $order->email }}<br>{{ $order->phone }}</td>
                    <td>{{ \App\Models\Order::DELIVERY[$order->delivery_method]['name'] }}<br>{{ $order->address }}</td>
                    <td>@foreach ($order->items as $item){{ $item->quantity }} × {{ $item->product_name }} ({{ $item->size }})<br>@endforeach</td>
                    <td>{{ number_format($order->total, 2, ',', ' ') }} €</td>
                </tr>
            @empty
                <tr><td colspan="6">Tellimusi veel pole.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links('partials.pagination') }}
@endsection
