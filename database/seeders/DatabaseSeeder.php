<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Venue;
use App\Models\Speaker;
use App\Models\Talk;
use App\Models\Conference;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create required related data first
        Venue::factory(10)->create();
        Speaker::factory(20)->create();
        Talk::factory(100)->create();

        // Now seed conferences which will attach random talks
        Conference::factory(50)->create();

        // (Optional) You can also seed users if needed
        // User::factory(10)->create();
    }
}
