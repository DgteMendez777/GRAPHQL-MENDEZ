<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Persona;

class PersonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only seed personas if table is empty to avoid creating duplicates
        if (\App\Models\Persona::count() === 0) {
            Persona::factory()->count(20)->create();
        }

    }
}
