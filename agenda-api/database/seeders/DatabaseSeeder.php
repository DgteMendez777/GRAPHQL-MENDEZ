<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create the default admin user only if it doesn't exist yet.
        // We keep the factory behavior (password hashing, etc.) for the first creation,
        // but avoid duplicate inserts on repeated seeding.
        if (!User::where('email', 'admin@sis258.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'admin@sis258.com',
            ]);
        }
        $this->call([
            PersonaSeeder::class,
        ]);
    }   
}
