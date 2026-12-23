<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['product_id', 'product_name', 'size', 'price', 'quantity'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }
}
