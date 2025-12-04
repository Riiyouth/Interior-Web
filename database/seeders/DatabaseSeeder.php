<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create test user only if it doesn't already exist (idempotent)
        \App\Models\User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );
        // Seed navigation links and products
        $this->call([
            \Database\Seeders\NavLinksSeeder::class,
            \Database\Seeders\ImagesSeeder::class,
            \Database\Seeders\ProductsSeeder::class,
        ]);
    }
}
