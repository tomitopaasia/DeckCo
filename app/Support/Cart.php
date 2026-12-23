<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Ostukorv sessioonis. Hoiame ainult toote ID-d, suurust ja kogust.
 * Hind loetakse alati andmebaasist, et ostja ei saaks seda muuta.
 */
class Cart
{
    public const MAX_QUANTITY = 10;

    public function add(Product $product, string $size, int $quantity): void
    {
        $items = $this->items();
        $key = md5($product->id.'|'.$size);
        $quantity += $items[$key]['quantity'] ?? 0;

        $items[$key] = [
            'product_id' => $product->id,
            'size' => $size,
            'quantity' => min($quantity, self::MAX_QUANTITY),
        ];
        $this->save($items);
    }

    public function update(string $key, int $quantity): void
    {
        $items = $this->items();

        if (isset($items[$key])) {
            $items[$key]['quantity'] = $quantity;
            $this->save($items);
        }
    }

    public function remove(string $key): void
    {
        $items = $this->items();
        unset($items[$key]);
        $this->save($items);
    }

    public function clear(): void
    {
        session()->forget('cart');
    }

    public function count(): int
    {
        return array_sum(array_column($this->items(), 'quantity'));
    }

    /** Ostukorvi read koos tootega. Kustutatud tooted jäävad välja. */
    public function lines(): Collection
    {
        $items = collect($this->items());
        $products = Product::with('images')->findMany($items->pluck('product_id')->unique())->keyBy('id');

        return $items
            ->filter(fn ($item) => $products->has($item['product_id']))
            ->map(fn ($item) => (object) [
                'product' => $products[$item['product_id']],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'sum' => round($products[$item['product_id']]->price * $item['quantity'], 2),
            ]);
    }

    private function items(): array
    {
        return session('cart', []);
    }

    private function save(array $items): void
    {
        session(['cart' => $items]);
    }
}
