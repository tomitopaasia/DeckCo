<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        $with = ['images', 'brand'];

        return view('shop.home', [
            'newest' => Product::with($with)->latest()->orderByDesc('id')->take(4)->get(),
            'popular' => Product::with($with)->where('is_popular', true)->latest()->orderByDesc('id')->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'otsi' => ['nullable', 'string', 'max:100'],
            'kategooria' => ['nullable', 'integer'],
            'brand' => ['nullable', 'integer'],
            'max_hind' => ['nullable', 'numeric', 'min:0'],
            'jarjesta' => ['nullable', 'in:uued,odavad,kallid'],
        ]);

        return view('shop.products', [
            'products' => Product::with(['images', 'brand'])->filter($filters)->paginate(8)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): View
    {
        return view('shop.product', compact('product'));
    }
}
