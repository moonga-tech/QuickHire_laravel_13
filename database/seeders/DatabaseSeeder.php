<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin / test client — seeded with known password "password"
        // Leave the plain password here so the User model's `password` cast
        // (`'password' => 'hashed'`) will hash it automatically when saving.
        // Ensure test users exist and have a known password (idempotent)
        User::updateOrCreate(
            ['email' => 'client@example.com'],
            ['name' => 'Test Client', 'role' => 'client', 'password' => 'password']
        );

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'role' => 'client', 'is_admin' => true, 'password' => 'password']
        );

        $this->call([
            CategorySeeder::class,
            TechnicianSeeder::class,
        ]);
    }
}
