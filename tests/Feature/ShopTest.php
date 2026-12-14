<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private function product(int $stock = 10, int $price = 5000): Product
    {
        return Product::create(['title' => 'Produit '.uniqid(), 'slug' => 'produit-'.uniqid(), 'brand' => 'ATL', 'price' => $price, 'stock' => $stock, 'is_published' => true]);
    }

    private function customer(): User
    {
        return User::create(['name' => 'Client Test', 'email' => 'client'.uniqid().'@test.local', 'phone' => '0700000000', 'password' => 'password']);
    }

    private function admin(): User
    {
        $u = User::create(['name' => 'Admin', 'email' => 'admin@test.local', 'password' => 'password']);
        $u->forceFill(['is_admin' => true])->save();

        return $u;
    }

    public function test_customer_can_register(): void
    {
        $this->post('/inscription', ['name' => 'Awa', 'email' => 'awa@test.local', 'phone' => '0102030405', 'password' => 'secret123', 'password_confirmation' => 'secret123'])
            ->assertRedirect();
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'awa@test.local', 'is_admin' => false]);
    }

    public function test_full_order_flow_reserves_stock(): void
    {
        $product = $this->product(10, 4000);
        $user = $this->customer();

        $this->post(route('cart.add', $product), ['quantity' => 3])->assertRedirect();
        $this->get('/panier')->assertOk()->assertSee($product->title)->assertSee('12 000 FCFA');

        $this->actingAs($user)->post('/commande', [
            'customer_name' => 'Client Test', 'phone' => '0700000000', 'delivery_method' => 'livraison',
            'address' => 'Rue 12', 'city' => 'Cocody',
        ])->assertRedirect();

        $order = Order::first();
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(12000 + config('shop.shipping_fee'), $order->total);
        $this->assertMatchesRegularExpression('/^CMD-\d{8}-0001$/', $order->number);
        $this->assertSame([], session('cart', []));

        $this->actingAs($user)->get('/mon-compte/commandes')->assertOk()->assertSee($order->number);
    }

    public function test_pickup_is_free_and_needs_no_address(): void
    {
        $product = $this->product(5, 3000);
        $user = $this->customer();
        $this->actingAs($user)->post(route('cart.add', $product));
        $this->actingAs($user)->post('/commande', ['customer_name' => 'X', 'phone' => '0700000000', 'delivery_method' => 'retrait'])->assertRedirect();
        $this->assertSame(3000, Order::first()->total);
    }

    public function test_delivery_requires_address(): void
    {
        $product = $this->product();
        $user = $this->customer();
        $this->actingAs($user)->post(route('cart.add', $product));
        $this->actingAs($user)->post('/commande', ['customer_name' => 'X', 'phone' => '0700000000', 'delivery_method' => 'livraison'])
            ->assertSessionHasErrors(['address', 'city']);
    }

    public function test_out_of_stock_product_cannot_be_added_to_cart(): void
    {
        $product = $this->product(0);
        $this->post(route('cart.add', $product))->assertSessionHas('error');
        $this->assertSame([], session('cart', []));
    }

    public function test_checkout_requires_login(): void
    {
        $this->get('/commande')->assertRedirect('/connexion');
    }

    public function test_customer_only_sees_own_orders(): void
    {
        $product = $this->product();
        $owner = $this->customer();
        $other = $this->customer();
        $this->actingAs($owner)->post(route('cart.add', $product));
        $this->actingAs($owner)->post('/commande', ['customer_name' => 'X', 'phone' => '0700000000', 'delivery_method' => 'retrait']);
        $order = Order::first();

        $this->actingAs($other)->get(route('account.orders.show', $order))->assertNotFound();
    }

    public function test_admin_status_change_and_cancellation_restores_stock(): void
    {
        $product = $this->product(5);
        $user = $this->customer();
        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);
        $this->actingAs($user)->post('/commande', ['customer_name' => 'X', 'phone' => '0700000000', 'delivery_method' => 'retrait']);
        $order = Order::first();
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'confirmee'])->assertRedirect();
        $this->actingAs($user)->get(route('account.orders.show', $order))->assertSee('Confirmée');

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'annulee']);
        $this->assertSame(5, $product->fresh()->stock);
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), ['status' => 'livree'])->assertSessionHasErrors('status');
    }

    public function test_customer_cannot_access_admin(): void
    {
        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
    }

    public function test_all_pages_render_with_demo_data(): void
    {
        $this->seed();
        $product = Product::first();
        $category = Category::first();
        foreach (['/', '/catalogue', '/catalogue?q=onduleur&sort=prix_asc', "/categorie/{$category->slug}", "/produit/{$product->slug}", '/panier', '/realisations', "/realisations/".\App\Models\Project::first()->slug, '/devis', "/devis?produit={$product->slug}",
            '/a-propos', '/contact', '/conditions-de-vente', '/connexion', '/inscription', '/mot-de-passe-oublie'] as $url) {
            $this->get($url)->assertOk();
        }
        $client = User::where('email', 'client@atl.test')->first();
        $order = $client->orders()->first();
        foreach (['/mon-compte/commandes', "/mon-compte/commandes/{$order->number}", '/mon-compte/profil'] as $url) {
            $this->actingAs($client)->get($url)->assertOk();
        }
        $this->actingAs($client)->post(route('cart.add', $product));
        $this->actingAs($client)->get('/commande')->assertOk();

        $admin = User::where('is_admin', true)->first();
        foreach (['/admin', '/admin/commandes', "/admin/commandes/{$order->number}", '/admin/produits', '/admin/produits/create',
            "/admin/produits/{$product->slug}/edit", '/admin/categories', '/admin/clients', '/admin/devis', '/admin/realisations', '/admin/realisations/create', '/admin/devis/'.\App\Models\QuoteRequest::first()->id] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_visitor_can_request_a_quote(): void
    {
        $product = $this->product();
        $this->post('/devis', ['name' => 'Awa Koné', 'phone' => '0700000000', 'email' => 'awa@example.com', 'city' => 'Abidjan',
            'subject' => 'Installation solaire', 'message' => 'Besoin d\'un devis pour un kit 3 kVA.', 'product_id' => $product->id])
            ->assertRedirect('/devis/merci');
        $this->assertDatabaseHas('quote_requests', ['name' => 'Awa Koné', 'status' => 'nouveau', 'product_id' => $product->id]);
    }

    public function test_quote_honeypot_blocks_bots(): void
    {
        $this->post('/devis', ['name' => 'Bot', 'phone' => '1', 'subject' => 'x', 'message' => 'spam', 'website' => 'http://spam'])
            ->assertSessionHasErrors('website');
        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_validated_wholesaler_gets_wholesale_price_from_min_quantity(): void
    {
        $product = $this->product(20, 100000);
        $product->update(['wholesale_price' => 85000, 'wholesale_min_qty' => 5]);
        $pending = User::factory()->create(['account_type' => 'grossiste', 'company' => 'X', 'wholesale_status' => 'en_attente']);
        $wholesaler = User::factory()->create(['account_type' => 'grossiste', 'company' => 'Y', 'wholesale_status' => 'valide']);

        $this->assertSame(100000, $product->unitPriceFor(null, 10));
        $this->assertSame(100000, $product->unitPriceFor($pending, 10));
        $this->assertSame(100000, $product->unitPriceFor($wholesaler, 4));
        $this->assertSame(85000, $product->unitPriceFor($wholesaler, 5));

        $order = app(\App\Services\OrderService::class)->place($wholesaler, [$product->id => 6], ['delivery_method' => 'retrait', 'customer_name' => 'Y', 'phone' => '1']);
        $this->assertTrue($order->is_wholesale);
        $this->assertSame(510000, $order->subtotal);
    }

    public function test_wholesale_registration_needs_admin_validation(): void
    {
        $this->post('/inscription', ['name' => 'Revendeur', 'email' => 'rev@example.com', 'phone' => '0700000000', 'password' => 'secret123', 'password_confirmation' => 'secret123',
            'account_type' => 'grossiste', 'company' => 'Rev SARL'])->assertRedirect();
        $user = User::where('email', 'rev@example.com')->first();
        $this->assertTrue($user->isPendingWholesaler());

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->patch(route('admin.customers.wholesale', $user), ['status' => 'valide'])->assertRedirect();
        $this->assertTrue($user->fresh()->isWholesaler());
    }

    public function test_ac_advisor_lists_air_conditioners_with_btu(): void
    {
        $p = $this->product(5, 185000);
        $p->update(['title' => 'Climatiseur split 1 CV', 'specs' => "Puissance : 9 000 BTU (1 CV)"]);
        $this->product(5, 50000); // sans BTU : ignoré

        $this->get('/quel-climatiseur')->assertOk()
            ->assertSee('Quel climatiseur')
            ->assertSee('Climatiseur split 1 CV')->assertSee('u0022btu\u0022:9000', false);
        $this->get('/devis?sujet=Climatisation&besoin=Salon+de+30+m2')->assertOk()->assertSee('Salon de 30 m2');
    }

    public function test_phone_is_required_and_validated_then_normalized(): void
    {
        $user = $this->customer();
        $product = $this->product(5, 10000);
        $this->actingAs($user)->post('/panier/'.$product->slug, ['quantity' => 1]);

        $this->actingAs($user)->post('/commande', ['customer_name' => 'X', 'delivery_method' => 'retrait'])->assertSessionHasErrors('phone');
        $this->actingAs($user)->post('/commande', ['customer_name' => 'X', 'phone' => '12345', 'delivery_method' => 'retrait'])->assertSessionHasErrors('phone');
        $this->actingAs($user)->post('/commande', ['customer_name' => 'X', 'phone' => '07 08 09 10 11', 'delivery_method' => 'retrait'])->assertRedirect();

        $order = \App\Models\Order::latest('id')->first();
        $this->assertSame('+225 07 08 09 10 11', $order->phone);
        $this->assertSame('https://wa.me/2250708091011', $order->phoneWhatsapp());
        $this->assertTrue(\App\Support\Phone::isValid('+33 6 12 34 56 78'));
        $this->post('/devis', ['name' => 'A', 'phone' => 'abc', 'subject' => 's', 'message' => 'm'])->assertSessionHasErrors('phone');
    }

    public function test_orders_counter_sales_and_entries_share_one_traced_stock(): void
    {
        $admin = $this->admin();
        $product = $this->product(10, 20000);
        $stock = app(\App\Services\StockService::class);

        app(\App\Services\OrderService::class)->place($this->customer(), [$product->id => 3], ['delivery_method' => 'retrait', 'customer_name' => 'Y', 'phone' => '0700000000']);
        $this->assertSame(7, $product->fresh()->stock);

        $this->actingAs($admin)->post('/admin/comptoir', ['items' => [['product_id' => $product->id, 'quantity' => 2]], 'payment_method' => 'especes', 'amount_paid' => 50000])->assertRedirect();
        $this->assertSame(5, $product->fresh()->stock);

        $this->actingAs($admin)->post('/admin/stock/entree', ['product_id' => $product->id, 'quantity' => 10, 'unit_price' => 15000])->assertRedirect();
        $this->assertSame(15, $product->fresh()->stock);
        $this->assertSame(15000, $product->fresh()->purchase_price);

        $this->actingAs($admin)->post('/admin/stock/inventaire', ['counts' => [$product->id => 14]])->assertRedirect();
        $this->assertSame(14, $product->fresh()->stock);

        $this->assertSame(['commande', 'vente', 'entree', 'ajustement'], \App\Models\StockMovement::where('product_id', $product->id)->orderBy('id')->pluck('type')->all());

        foreach (['/admin/stock', '/admin/stock/mouvements', '/admin/stock/entree', '/admin/stock/sortie', '/admin/stock/inventaire', '/admin/comptoir', '/admin/comptoir/nouvelle-vente', '/admin/fournisseurs', '/admin/fournisseurs/create'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($this->customer())->get('/admin/stock')->assertForbidden();
    }
}
