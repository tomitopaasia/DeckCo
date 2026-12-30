<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAdmin();
        $this->createProducts();
    }

    private function createAdmin(): void
    {
        $email = config('shop.admin_email');
        $password = config('shop.admin_password');

        if (! $email || ! $password) {
            $this->command?->warn('Adminit ei loodud: täida .env failis ADMIN_EMAIL ja ADMIN_PASSWORD.');

            return;
        }

        // Mudel User räsib parooli ise (cast "hashed").
        User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
    }

    private function createProducts(): void
    {
        if (Product::exists()) {
            return;
        }

        $rows = json_decode(file_get_contents(database_path('data/tooted.json')), true, flags: JSON_THROW_ON_ERROR);

        // Uued tooted luuakse viimasena, et need oleksid avalehel eespool.
        foreach (collect($rows)->sortBy('uus') as $row) {
            $product = Product::create([
                'category_id' => Category::firstOrCreate(['name' => $row['kategooria']])->id,
                'brand_id' => Brand::firstOrCreate(['name' => $row['bränd']])->id,
                'name' => $row['nimi'],
                'description' => $row['kirjeldus'],
                'price' => $row['hind'],
                'sizes' => $row['suurus'],
                'is_popular' => $row['populaarne'],
            ]);

            foreach ($row['pildid'] as $name) {
                $this->addImage($product, $name);
            }
        }
    }

    private function addImage(Product $product, string $name): void
    {
        foreach ([400, 800] as $width) {
            Storage::disk('public')->put("products/$name-$width.webp", file_get_contents(database_path("data/pildid/$name-$width.webp")));
        }

        $product->images()->create(['path' => "products/$name-800.webp"]);
    }
}
