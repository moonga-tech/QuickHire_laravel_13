<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\TechnicianProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class TechnicianSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $locations = ['Kitwe CBD', 'Parklands', 'Nkana East', 'Riverside', 'Bulangililo', 'Wusakile'];

        foreach ($categories as $category) {
            // 3 technicians per category
            for ($i = 0; $i < 3; $i++) {
                $user = User::factory()->technician()->create();

                TechnicianProfile::create([
                    'user_id'     => $user->id,
                    'category_id' => $category->id,
                    'bio'         => fake()->sentence(12),
                    'location'    => fake()->randomElement($locations),
                    'hourly_rate' => fake()->randomElement([50, 75, 100, 120, 150]),
                    'is_available'=> true,
                ]);
            }
        }
    }
}
