<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['category', 'brand'])->latest()->orderByDesc('id')->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return $this->form(new Product);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->save($request, new Product);

        return redirect()->route('admin.products.index')->with('status', 'Toode on lisatud.');
    }

    public function edit(Product $product): View
    {
        return $this->form($product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->save($request, $product);

        return redirect()->route('admin.products.index')->with('status', 'Toode on muudetud.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->images->each->deleteWithFile();
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Toode on kustutatud.');
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->pluck('name'),
            'brands' => Brand::orderBy('name')->pluck('name'),
        ]);
    }

    private function save(ProductRequest $request, Product $product): void
    {
        $data = $request->validated();

        $product->fill([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'sizes' => $request->sizeList(),
            'is_popular' => $request->boolean('is_popular'),
            // Uus kategooria või bränd luuakse siis, kui sellist veel ei ole.
            'category_id' => Category::firstOrCreate(['name' => $data['category']])->id,
            'brand_id' => Brand::firstOrCreate(['name' => $data['brand']])->id,
        ])->save();

        // Otsime ainult selle toote pilte, et teise toote pilti ei saaks kustutada.
        $product->images()->whereKey($data['remove_images'] ?? [])->get()->each->deleteWithFile();

        foreach ($request->file('images', []) as $file) {
            $product->images()->create(['path' => $file->store('products', 'public')]);
        }
    }
}
