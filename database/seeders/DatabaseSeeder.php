<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
// ✅ Correct imports (capital “D” and “S”)
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\FacultySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Optional test user
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // ✅ Correctly call your seeders
        $this->call([
            BlogPostSeeder::class,
            FacultySeeder::class,
        ]);
    }
}
