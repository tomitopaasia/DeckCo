<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private array $form = [
        'name' => 'Uus laud', 'description' => 'Hea laud.', 'price' => '64,90',
        'category' => 'Rulalauad', 'brand' => 'Deck Co.', 'sizes' => '8.0", 8.25", ',
    ];

    private function png(string $name = 'pilt.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    public function test_guest_cannot_open_or_change_admin(): void
    {
        $product = $this->product();

        foreach (['/admin/products', '/admin/products/create', "/admin/products/$product->id/edit", '/admin/messages', '/admin/orders'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
        $this->post('/admin/products', $this->form)->assertRedirect('/admin/login');
        $this->put("/admin/products/$product->id", $this->form)->assertRedirect('/admin/login');
        $this->delete("/admin/products/$product->id")->assertRedirect('/admin/login');
        $this->assertSame(['Pusa'], Product::pluck('name')->all());
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['password' => 'oige-parool']);
        $this->assertNotSame('oige-parool', $user->password);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'vale'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'oige-parool'])->assertRedirect('/admin/products');
        $this->assertAuthenticated();
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_login_is_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'a@b.ee', 'password' => 'vale'])->assertRedirect();
        }
        $this->post('/admin/login', ['email' => 'a@b.ee', 'password' => 'vale'])->assertStatus(429);
    }

    public function test_admin_can_create_update_and_delete_product_with_images(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post('/admin/products', [...$this->form, 'is_popular' => '1', 'images' => [$this->png('a.png'), $this->png('b.png')]])
            ->assertSessionHasNoErrors()->assertRedirect('/admin/products');
        $product = Product::sole();
        $this->assertSame('64.90', $product->price);
        $this->assertSame(['8.0"', '8.25"'], $product->sizes);
        $this->assertTrue($product->is_popular);
        [$first, $second] = $product->images;
        Storage::disk('public')->assertExists([$first->path, $second->path]);

        $this->get("/admin/products/$product->id/edit")->assertOk()->assertSee('Uus laud');
        $this->put("/admin/products/$product->id", [...$this->form, 'name' => 'Muudetud', 'remove_images' => [$first->id]])->assertRedirect('/admin/products');
        $product->refresh();
        $this->assertSame('Muudetud', $product->name);
        $this->assertFalse($product->is_popular);
        Storage::disk('public')->assertMissing($first->path);
        Storage::disk('public')->assertExists($second->path);

        $this->delete("/admin/products/$product->id")->assertRedirect('/admin/products');
        $this->assertDatabaseEmpty('products');
        $this->assertDatabaseEmpty('product_images');
        Storage::disk('public')->assertMissing($second->path);
    }

    public function test_cannot_remove_another_products_image(): void
    {
        Storage::fake('public');
        $other = $this->product(['name' => 'Teine'])->images()->create(['path' => 'products/x.png']);
        $product = $this->product();

        $this->actingAs(User::factory()->create())
            ->put("/admin/products/$product->id", [...$this->form, 'remove_images' => [$other->id]]);
        $this->assertModelExists($other);
    }

    public function test_product_form_is_validated(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/products', ['price' => '-1', 'sizes' => ' , ', 'images' => [UploadedFile::fake()->create('viirus.php', 1)]])
            ->assertSessionHasErrors(['name', 'description', 'price', 'category', 'brand', 'sizes', 'images.0']);
        $this->assertDatabaseEmpty('products');
    }

    public function test_admin_can_read_and_delete_messages(): void
    {
        $message = ContactMessage::create(['name' => 'Mari', 'email' => 'mari@example.com', 'message' => '<script>alert(1)</script>']);
        $this->actingAs(User::factory()->create());

        $this->get('/admin/messages')->assertOk()->assertSee('Mari')->assertDontSee('<script>alert(1)</script>', false);
        $this->delete("/admin/messages/$message->id")->assertRedirect();
        $this->assertModelMissing($message);
    }
}
