<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * User Seeder
 *
 * Seeds the database with an admin user and 10 fake users for testing.
 * Admin credentials: admin@example.com / password
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
        ]);

        // Create 10 random users
        User::factory(10)->create();
    }
}
