<?php

namespace Tests\Feature;

use App\Mail\ContactReceived;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private array $customer = [
        'name' => 'Mari Maasikas', 'email' => 'mari@example.com', 'phone' => '+372 5555 5555',
        'delivery_method' => 'automaat', 'address' => 'Kristiine keskus',
    ];

    public function test_pages_open_with_sample_data(): void
    {
        $this->seed();

        foreach (['/', '/tooted', '/tooted/buldogi-pusa', '/kontakt', '/ostukorv', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/tooted/pole-olemas')->assertNotFound();
        $this->get('/tooted/buldog-80-laud')->assertSee('products/toode-laud-400.webp')->assertSee('Näita pilti 3');
        Storage::disk('public')->assertExists('products/toode-laud-800.webp');
    }

    public function test_products_can_be_filtered_searched_and_sorted(): void
    {
        $this->product(['name' => 'Kallis pusa', 'price' => 90]);
        $this->product(['name' => 'Odav pusa', 'price' => 20]);
        $board = $this->product(['name' => 'Laud', 'price' => 60,
            'category_id' => Category::create(['name' => 'Lauad'])->id, 'brand_id' => Brand::create(['name' => 'Deck Co.'])->id]);

        $this->get("/tooted?kategooria=$board->category_id")->assertSee('Laud')->assertDontSee('Kallis pusa');
        $this->get("/tooted?brand=$board->brand_id")->assertSee('Laud')->assertDontSee('Odav pusa');
        $this->get('/tooted?max_hind=60')->assertSee('Odav pusa')->assertSee('Laud')->assertDontSee('Kallis pusa');
        $this->get('/tooted?otsi=pusa&jarjesta=odavad')->assertSeeInOrder(['Odav pusa', 'Kallis pusa'])->assertDontSee('<h3>Laud', false);
        $this->get('/tooted?'.http_build_query(['otsi' => "' OR 1=1 --"]))->assertOk()->assertSee('Selliste filtritega tooteid pole.');
    }

    public function test_same_name_gets_a_different_address(): void
    {
        $this->assertSame(['pusa', 'pusa-2'], [$this->product()->slug, $this->product()->slug]);
    }

    public function test_contact_form_saves_and_sends_message(): void
    {
        Mail::fake();
        $this->post('/kontakt', ['name' => 'Mari', 'email' => 'mari@example.com', 'message' => 'Kas pusa on laos?'])
            ->assertRedirect('/kontakt')->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', ['email' => 'mari@example.com', 'message' => 'Kas pusa on laos?']);
        Mail::assertSent(ContactReceived::class, fn ($mail) => $mail->hasTo('tere@deckco.example') && $mail->hasReplyTo('mari@example.com'));
    }

    public function test_contact_form_is_validated(): void
    {
        Mail::fake();
        $this->post('/kontakt', ['name' => '', 'email' => 'vale', 'message' => ''])->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseEmpty('contact_messages');
        Mail::assertNothingSent();
    }

    public function test_message_is_kept_when_mail_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('Meiliserver ei vasta'));
        $this->post('/kontakt', ['name' => 'Mari', 'email' => 'mari@example.com', 'message' => 'Tere poest!'])->assertRedirect('/kontakt');
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_order_uses_prices_from_database(): void
    {
        $product = $this->product();
        $this->post('/ostukorv/pusa', ['size' => 'M', 'quantity' => 2, 'price' => 0.01])->assertSessionHasNoErrors();
        $this->get('/ostukorv')->assertSee('119,80');

        $this->post('/tellimus', [...$this->customer, 'total' => 1])->assertSessionHasNoErrors()->assertRedirect('/ostukorv');

        $order = Order::with('items')->sole();
        $this->assertSame('123.30', $order->total);
        $this->assertSame([$product->id, 'M', '59.90', 2], [$order->items[0]->product_id, $order->items[0]->size, $order->items[0]->price, $order->items[0]->quantity]);
        $this->get('/ostukorv')->assertSee('Ostukorv on tühi.');

        $product->delete();
        $this->assertSame('Pusa', $order->fresh()->items[0]->product_name);
        $this->actingAs(User::factory()->create())->get('/admin/orders')->assertOk()->assertSee('Mari Maasikas');
    }

    public function test_cart_quantity_can_be_changed_and_removed(): void
    {
        $this->product();
        $this->post('/ostukorv/pusa', ['size' => 'S', 'quantity' => 8]);
        $this->post('/ostukorv/pusa', ['size' => 'S', 'quantity' => 8]);
        $key = array_key_first(session('cart'));
        $this->assertSame(10, session("cart.$key.quantity"));

        $this->patch("/ostukorv/$key", ['quantity' => 3]);
        $this->assertSame(3, session("cart.$key.quantity"));
        $this->patch("/ostukorv/$key", ['quantity' => 0])->assertSessionHasErrors('quantity');
        $this->delete("/ostukorv/$key");
        $this->assertSame([], session('cart'));
    }

    public function test_bad_cart_and_order_data_is_refused(): void
    {
        $this->product();
        $this->post('/ostukorv/pusa', ['quantity' => 1])->assertSessionHasErrors(['size' => 'Vali enne suurus.']);
        $this->post('/ostukorv/pusa', ['size' => 'XXL', 'quantity' => 1])->assertSessionHasErrors('size');
        $this->post('/tellimus', $this->customer);
        $this->assertDatabaseEmpty('orders');

        $this->post('/ostukorv/pusa', ['size' => 'S', 'quantity' => 1]);
        $this->post('/tellimus', [...$this->customer, 'address' => ''])->assertSessionHasErrors('address');
        $this->post('/tellimus', [...$this->customer, 'delivery_method' => 'droon'])->assertSessionHasErrors('delivery_method');
        $this->assertDatabaseEmpty('orders');
        $this->post('/tellimus', [...$this->customer, 'delivery_method' => 'pood', 'address' => ''])->assertSessionHasNoErrors();
        $this->assertSame('59.90', Order::sole()->total);
    }
}
