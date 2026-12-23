<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function store(Request $request, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ]{5,}$/'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY))],
            'address' => ['nullable', 'required_if:delivery_method,automaat', 'string', 'max:255'],
        ]);

        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Ostukorv on tühi.');
        }

        $delivery = Order::DELIVERY[$data['delivery_method']]['price'];

        // Tellimus ja selle read salvestatakse koos: kas kõik või mitte midagi.
        DB::transaction(function () use ($data, $lines, $delivery) {
            $order = Order::create([
                ...$data,
                'delivery_price' => $delivery,
                'total' => $lines->sum('sum') + $delivery,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'product_name' => $line->product->name,
                    'size' => $line->size,
                    'price' => $line->product->price,
                    'quantity' => $line->quantity,
                ]);
            }
        });

        $cart->clear();

        return redirect()->route('cart.index')->with('status', 'Tellimus on esitatud.');
    }
}
