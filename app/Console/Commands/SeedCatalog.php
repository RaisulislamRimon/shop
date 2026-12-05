<?php

namespace App\Console\Commands;

use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Console\Command;

class SeedCatalog extends Command
{
    protected $signature = 'shop:seed-catalog';

    protected $description = 'Seed the demo catalogue once, without creating demo user accounts';

    public function handle(): int
    {
        if (Product::query()->exists()) {
            $this->info('The catalogue already has products; skipping the demo seed.');

            return self::SUCCESS;
        }

        $this->call('db:seed', ['--class' => CategorySeeder::class, '--force' => true]);
        $this->call('db:seed', ['--class' => ProductSeeder::class, '--force' => true]);

        $this->info('Demo catalogue seeded.');

        return self::SUCCESS;
    }
}
