<?php

namespace Tests\Feature;

use App\Mail\AdminNewOrder;
use App\Mail\ContactMessage;
use App\Mail\OrderConfirmation;
use App\Mail\OrderStatusUpdated;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        Mail::fake();
    }

    public function test_storefront_pages_load(): void
    {
        $product = Product::active()->latest()->latest('id')->firstOrFail();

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

        $this->get('/products?q=denim')
            ->assertOk()
            ->assertSee('Denim Jacket');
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

        $this->get(route('checkout.success', $order))->assertOk()->assertSee('Thank you for your order')->assertSee($order->order_number);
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

        $this->get(route('admin.orders.index'))->assertOk()->assertSee($order->order_number);
        $this->get(route('admin.orders.show', $order))->assertOk()->assertSee('Demo Customer');

        $this->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_SHIPPED, $order->fresh()->status);
    }

    public function test_customer_can_register_and_log_in(): void
    {
        Notification::fake();

        $this->post(route('register'), [
            'name' => 'New Customer',
            'email' => 'new@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'new@example.com')->firstOrFail();

        $this->assertAuthenticated();
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'new@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_unverified_customers_must_verify_their_email_before_checkout(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('checkout.create'))
            ->assertRedirect(route('verification.notice'));

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verify your email');
    }

    public function test_customer_can_verify_their_email_with_the_signed_link(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($url)->assertRedirect(route('home'));

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_verification_email_can_be_resent(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_customer_can_reset_a_forgotten_password(): void
    {
        Notification::fake();

        $user = User::where('email', 'customer@shop.test')->firstOrFail();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $token = null;

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'brand-new-password',
            'password_confirmation' => 'brand-new-password',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('brand-new-password', $user->fresh()->password));
    }

    public function test_password_reset_rejects_an_invalid_or_expired_token(): void
    {
        $user = User::where('email', 'customer@shop.test')->firstOrFail();

        $this->post(route('password.update'), [
            'token' => 'not-a-real-token',
            'email' => $user->email,
            'password' => 'brand-new-password',
            'password_confirmation' => 'brand-new-password',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_cancelling_an_order_restores_product_stock(): void
    {
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $stockBefore = $product->stock;

        $order = $this->createOrderFor($customer, $product, 2);

        $this->assertSame($stockBefore - 2, $product->fresh()->stock);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_CANCELLED])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame($stockBefore, $product->fresh()->stock);

        // Cancelling again must not restore the stock a second time.
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_CANCELLED])
            ->assertRedirect();

        $this->assertSame($stockBefore, $product->fresh()->stock);
    }

    public function test_reopening_a_cancelled_order_reserves_stock_again(): void
    {
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $stockBefore = $product->stock;

        $order = $this->createOrderFor($customer, $product, 2);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_CANCELLED]);

        $this->assertSame($stockBefore, $product->fresh()->stock);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_PROCESSING])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_PROCESSING, $order->fresh()->status);
        $this->assertSame($stockBefore - 2, $product->fresh()->stock);
    }

    public function test_cancelled_order_cannot_be_reopened_when_stock_is_gone(): void
    {
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();

        $order = $this->createOrderFor($customer, $product, 2);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_CANCELLED]);

        // Someone else buys the remaining units before the order is re-opened.
        $product->update(['stock' => 1]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_PENDING])
            ->assertSessionHasErrors('status');

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_cart_page_shows_the_shipping_and_tax_breakdown(): void
    {
        config([
            'shop.shipping.flat_rate' => 7.50,
            'shop.shipping.free_over' => null,
            'shop.tax.rate' => 10,
            'shop.tax.included' => false,
            'shop.tax.apply_to_shipping' => true,
        ]);

        $product = Product::active()->firstOrFail();
        $product->update(['price' => 20]);

        $this->post(route('cart.add', $product), ['quantity' => 2]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Subtotal')
            ->assertSee('7.50')
            ->assertSee('4.75')
            ->assertSee('52.25');
    }

    public function test_order_totals_include_flat_shipping_and_tax(): void
    {
        config([
            'shop.shipping.flat_rate' => 7.50,
            'shop.shipping.free_over' => null,
            'shop.tax.rate' => 10,
            'shop.tax.included' => false,
            'shop.tax.apply_to_shipping' => true,
        ]);

        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $product->update(['price' => 20]);

        $order = $this->checkoutWith($customer, $product, 2);

        $this->assertSame('40.00', $order->subtotal);
        $this->assertSame('7.50', $order->shipping_total);
        $this->assertSame('4.75', $order->tax_total);
        $this->assertSame('10.00', $order->tax_rate);
        $this->assertSame('52.25', $order->total);
    }

    public function test_shipping_becomes_free_over_the_configured_threshold(): void
    {
        config([
            'shop.shipping.flat_rate' => 7.50,
            'shop.shipping.free_over' => 50,
            'shop.tax.rate' => 0,
        ]);

        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $product->update(['price' => 30]);

        $order = $this->checkoutWith($customer, $product, 2);

        $this->assertSame('60.00', $order->subtotal);
        $this->assertSame('0.00', $order->shipping_total);
        $this->assertSame('0.00', $order->tax_total);
        $this->assertSame('60.00', $order->total);
    }

    public function test_tax_is_only_reported_when_prices_include_it(): void
    {
        config([
            'shop.shipping.flat_rate' => 10,
            'shop.shipping.free_over' => null,
            'shop.tax.rate' => 20,
            'shop.tax.included' => true,
            'shop.tax.apply_to_shipping' => false,
        ]);

        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();
        $product->update(['price' => 60]);

        $order = $this->checkoutWith($customer, $product, 1);

        $this->assertSame('60.00', $order->subtotal);
        $this->assertSame('10.00', $order->shipping_total);
        $this->assertSame('10.00', $order->tax_total);
        $this->assertSame('70.00', $order->total);
    }

    public function test_every_order_gets_a_unique_readable_order_number(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();

        $first = $this->createOrderFor($customer, $product, 1);
        $second = $this->createOrderFor($customer, $product, 1);

        $this->assertMatchesRegularExpression('/^SHP-\d{8}-[A-Z0-9]{6}$/', $first->order_number);
        $this->assertMatchesRegularExpression('/^SHP-\d{8}-[A-Z0-9]{6}$/', $second->order_number);
        $this->assertNotSame($first->order_number, $second->order_number);
    }

    public function test_the_order_invoice_can_be_downloaded_as_a_pdf(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();

        $order = $this->createOrderFor($customer, $product, 1);

        $this->actingAs($customer)
            ->get(route('orders.invoice', $order))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('invoice-'.$order->order_number.'.pdf');

        $this->actingAs($admin)
            ->get(route('orders.invoice', $order))
            ->assertOk();
    }

    public function test_customers_cannot_download_another_customers_invoice(): void
    {
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $otherCustomer = User::factory()->create();
        $product = Product::active()->firstOrFail();

        $order = $this->createOrderFor($customer, $product, 1);

        $this->actingAs($otherCustomer)
            ->get(route('orders.invoice', $order))
            ->assertForbidden();
    }

    public function test_legal_pages_and_contact_page_load(): void
    {
        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertSee('Terms of Service');

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Privacy Policy');

        $this->get(route('legal.returns'))
            ->assertOk()
            ->assertSee('Returns & Refunds');

        $this->get(route('contact.show'))
            ->assertOk()
            ->assertSee('Contact us');
    }

    public function test_contact_form_sends_a_message_to_the_store(): void
    {
        Mail::fake();

        config(['shop.company.email' => 'store@example.com']);

        $this->post(route('contact.send'), [
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'subject' => 'Order question',
            'message' => 'Where is my order?',
        ])
            ->assertRedirect(route('contact.show'))
            ->assertSessionHas('status');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo('store@example.com')
                && $mail->senderEmail === 'jane@example.com'
                && $mail->subjectLine === 'Order question'
                && str_contains($mail->render(), 'Where is my order?');
        });
    }

    public function test_contact_form_is_validated_and_ignores_bots(): void
    {
        Mail::fake();

        $this->post(route('contact.send'), [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post(route('contact.send'), [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'subject' => 'Buy now',
            'message' => 'Cheap links',
            'website' => 'https://spam.example.com',
        ])->assertRedirect(route('contact.show'));

        Mail::assertNothingSent();
    }

    public function test_placing_an_order_emails_the_customer_and_the_store(): void
    {
        config(['shop.company.email' => 'store@example.com']);

        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();

        $order = $this->checkoutWith($customer, $product, 1);

        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail) use ($order) {
            $attachments = $mail->attachments();

            return $mail->hasTo($order->email)
                && $mail->order->is($order)
                && count($attachments) === 1
                && $attachments[0]->as === 'invoice-'.$order->order_number.'.pdf'
                && str_contains($mail->render(), $order->order_number);
        });

        Mail::assertSent(AdminNewOrder::class, function (AdminNewOrder $mail) use ($order) {
            return $mail->hasTo('store@example.com')
                && $mail->order->is($order)
                && str_contains($mail->render(), $order->order_number);
        });
    }

    public function test_customer_is_emailed_when_the_order_status_changes(): void
    {
        $admin = User::where('email', 'admin@shop.test')->firstOrFail();
        $customer = User::where('email', 'customer@shop.test')->firstOrFail();
        $product = Product::active()->firstOrFail();

        $order = $this->createOrderFor($customer, $product, 1);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect();

        Mail::assertSent(OrderStatusUpdated::class, function (OrderStatusUpdated $mail) use ($order, $customer) {
            return $mail->hasTo($customer->email)
                && $mail->order->is($order)
                && $mail->order->status === Order::STATUS_SHIPPED
                && str_contains($mail->render(), 'on its way');
        });

        Mail::assertSentCount(1);
    }

    /**
     * Place an order through the real checkout flow.
     */
    private function checkoutWith(User $user, Product $product, int $quantity): Order
    {
        $this->actingAs($user);
        $this->post(route('cart.add', $product), ['quantity' => $quantity]);

        $this->post(route('checkout.store'), [
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '0123456789',
            'address' => '12 Test Street',
            'city' => 'Dhaka',
        ]);

        return Order::query()->latest('id')->firstOrFail();
    }

    /**
     * Create a placed order and take its items out of stock, like checkout does.
     */
    private function createOrderFor(User $user, Product $product, int $quantity): Order
    {
        $product->decrement('stock', $quantity);

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '0123456789',
            'address' => '12 Test Street',
            'subtotal' => (float) $product->price * $quantity,
            'total' => (float) $product->price * $quantity,
            'status' => Order::STATUS_PENDING,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => $quantity,
            'line_total' => (float) $product->price * $quantity,
        ]);

        return $order;
    }
}
