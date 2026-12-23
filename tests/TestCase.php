<?php

namespace Tests;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function product(array $data = []): Product
    {
        return Product::create([
            'category_id' => Category::firstOrCreate(['name' => 'Riided'])->id,
            'brand_id' => Brand::firstOrCreate(['name' => 'Kivi'])->id,
            'name' => 'Pusa',
            'description' => 'Soe pusa.',
            'price' => 59.90,
            'sizes' => ['S', 'M'],
            ...$data,
        ]);
    }
}
