<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_storefront_pages_load(): void
    {
        $product = Product::active()->firstOrFail();

        $this->get('/')->assertOk()->assertSee('Latest arrivals');
        $this->get('/products')->assertOk()->assertSee($product->name);
        $this->get('/products/'.$product->slug)->assertOk()->assertSee($product->name);
        $this->get('/cart')->assertOk()->assertSee('Your cart is empty');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_products_can_be_searched_and_filtered_by_category(): void
    {
        $electronics = Category::where('name', 'Electronics')->firstOrFail();

        $this->get('/products?category='.$electronics->slug)
            ->assertOk()
            ->assertSee('Wireless Headphones')
            ->assertDontSee('Denim Jacket');

        $this->get('/products?q=Denim')
            ->assertOk()
            ->assertSee('Denim Jacket')
            ->assertDontSee('Wireless Headphones');
    }

    public function test_customer_can_add_update_and_remove_cart_items(): void
    {
        $product = Product::active()->firstOrFail();

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $this->patch(route('cart.update', $product), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));

        $this->delete(route('cart.remove', $product))
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))->assertSee('Your cart is empty');
    }

    public function test_guests_are_redirected_to_login_when_checking_out(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('login'));
    }

    public function test_customer_can_place_an_order_and_stock_is_reduced(): void
    {
        $user = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $stockBefore = $product->stock;

        $this->actingAs($user);
        $this->post(route('cart.add', $product), ['quantity' => 2]);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Demo Customer',
            'email' => 'customer@shop.test',
            'phone' => '0123456789',
            'address' => '12 Test Street',
            'city' => 'Dhaka',
            'notes' => 'Leave at the door',
        ]);

        $order = Order::firstOrFail();

        $response->assertRedirect(route('checkout.success', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $user->id,
            'status' => Order::STATUS_PENDING,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->assertSame($stockBefore - 2, $product->fresh()->stock);

        $this->get(route('checkout.success', $order))->assertOk()->assertSee('Thank you for your order');
        $this->get(route('cart.index'))->assertSee('Your cart is empty');
    }

    public function test_an_order_is_rejected_when_requested_quantity_exceeds_stock(): void
    {
        $user = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $product->update(['stock' => 1]);

        $this->actingAs($user);
        $this->post(route('cart.add', $product), ['quantity' => 3]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Demo Customer',
            'email' => 'customer@shop.test',
            'phone' => '0123456789',
            'address' => '12 Test Street',
        ])->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_customers_cannot_view_another_customers_order(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();

        $order = Order::create([
            'user_id' => $customer->id,
            'customer_name' => 'Demo Customer',
            'email' => 'customer@shop.test',
            'phone' => '0123456789',
            'address' => '12 Test Street',
            'total' => 50,
            'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('account.orders.show', $order))
            ->assertForbidden();
    }

    public function test_non_admin_cannot_open_the_admin_area(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_manage_products(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.products.create'))->assertOk();

        $this->post(route('admin.products.store'), [
            'name' => 'Test Product',
            'category_id' => $category->id,
            'description' => 'A product created by the test suite.',
            'price' => '12.50',
            'stock' => 5,
            'image' => UploadedFile::fake()->image('test.jpg'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Test Product')->firstOrFail();

        $this->assertSame('test-product', $product->slug);
        Storage::disk('public')->assertExists($product->image);

        $this->get(route('admin.products.edit', $product))->assertOk();

        $this->put(route('admin.products.update', $product), [
            'name' => 'Test Product Updated',
            'category_id' => $category->id,
            'description' => 'Updated description.',
            'price' => '15.00',
            'stock' => 8,
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertSame('Test Product Updated', $product->fresh()->name);
        $this->assertSame('test-product-updated', $product->fresh()->slug);

        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_manage_categories_and_see_orders(): void
    {
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();

        $this->actingAs($admin);

        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.categories.create'))->assertOk();

        $this->post(route('admin.categories.store'), ['name' => 'Garden'])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Garden')->firstOrFail();
        $this->assertSame('garden', $category->slug);

        $this->put(route('admin.categories.update', $category), ['name' => 'Outdoor'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('outdoor', $category->fresh()->slug);

        $order = Order::create([
            'user_id' => $customer->id,
            'customer_name' => 'Demo Customer',
            'email' => 'customer@shop.test',
            'phone' => '0123456789',
            'address' => '12 Test Street',
            'total' => 50,
            'status' => Order::STATUS_PENDING,
        ]);

        $this->get(route('admin.orders.index'))->assertOk()->assertSee('#'.$order->id);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Demo Customer');

        $this->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_SHIPPED, $order->fresh()->status);
    }

    public function test_customer_can_register_and_log_in(): void
    {
        $this->post(route('register'), [
            'name' => 'New Customer',
            'email' => 'new@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'new@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }
}
