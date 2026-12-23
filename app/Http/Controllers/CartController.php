<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index(): View
    {
        $lines = $this->cart->lines();

        return view('shop.cart', [
            'lines' => $lines,
            'subtotal' => $lines->sum('sum'),
            'delivery' => Order::DELIVERY,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'size' => ['required', 'string', Rule::in($product->sizes)],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.Cart::MAX_QUANTITY],
        ], ['size.required' => 'Vali enne suurus.']);

        $this->cart->add($product, $data['size'], (int) $data['quantity']);

        return back()->with('status', 'Lisatud ostukorvi.');
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:'.Cart::MAX_QUANTITY]]);
        $this->cart->update($key, (int) $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function destroy(string $key): RedirectResponse
    {
        $this->cart->remove($key);

        return redirect()->route('cart.index');
    }
}
