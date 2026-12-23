<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** Tarneviisid ja nende hinnad eurodes. */
    public const DELIVERY = [
        'automaat' => ['name' => 'Pakiautomaat', 'price' => 3.50],
        'pood' => ['name' => 'Poest järele', 'price' => 0.00],
    ];

    protected $fillable = ['name', 'email', 'phone', 'delivery_method', 'address', 'delivery_price', 'total'];

    protected function casts(): array
    {
        return ['delivery_price' => 'decimal:2', 'total' => 'decimal:2'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
