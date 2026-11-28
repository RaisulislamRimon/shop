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
            ['name' => 'Store Admin', 'password' => 'password'],
        );
        $admin->forceFill(['is_admin' => true])->save();

        User::firstOrCreate(
            ['email' => 'customer@shop.test'],
            ['name' => 'Demo Customer', 'password' => 'password'],
        );
    }
}
