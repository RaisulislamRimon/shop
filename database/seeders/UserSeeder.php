<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@shop.test'],
            ['name' => 'Store Admin', 'password' => 'password', 'email_verified_at' => now()],
        );
        $admin->forceFill([
            'is_admin' => true,
            'email_verified_at' => $admin->email_verified_at ?? now(),
        ])->save();

        $customer = User::firstOrCreate(
            ['email' => 'customer@shop.test'],
            ['name' => 'Demo Customer', 'password' => 'password', 'email_verified_at' => now()],
        );

        if (! $customer->email_verified_at) {
            $customer->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
