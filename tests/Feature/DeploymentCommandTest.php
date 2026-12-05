<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_seed_catalog_seeds_the_catalogue_only_once(): void
    {
        $this->assertSame(0, Product::count());

        $this->artisan('shop:seed-catalog')->assertSuccessful();

        $productCount = Product::count();
        $this->assertGreaterThan(0, $productCount);

        $this->artisan('shop:seed-catalog')->assertSuccessful();

        $this->assertSame($productCount, Product::count());
    }

    public function test_create_admin_creates_a_verified_admin(): void
    {
        $this->artisan('shop:create-admin', [
            'email' => 'owner@example.com',
            '--name' => 'Owner',
            '--password' => 'super-secret-password',
        ])->assertSuccessful();

        $user = User::where('email', 'owner@example.com')->firstOrFail();

        $this->assertTrue($user->is_admin);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(password_verify('super-secret-password', $user->password));
    }

    public function test_create_admin_promotes_an_existing_user(): void
    {
        $user = User::factory()->create(['email' => 'customer@example.com']);

        $this->artisan('shop:create-admin', ['email' => 'customer@example.com'])
            ->assertSuccessful();

        $user->refresh();

        $this->assertTrue($user->is_admin);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_create_admin_requires_a_password_for_a_new_user(): void
    {
        $this->artisan('shop:create-admin', ['email' => 'owner@example.com'])
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'owner@example.com']);
    }
}
