<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electrician',  'icon' => 'fa-solid fa-bolt'],
            ['name' => 'Plumber',      'icon' => 'fa-solid fa-wrench'],
            ['name' => 'Carpenter',    'icon' => 'fa-solid fa-screwdriver-wrench'],
            ['name' => 'Painter',      'icon' => 'fa-solid fa-paint-roller'],
            ['name' => 'Mason',        'icon' => 'fa-solid fa-brick-wall'],
            ['name' => 'Welder',       'icon' => 'fa-solid fa-fire-flame-curved'],
            ['name' => 'AC Technician','icon' => 'fa-solid fa-snowflake'],
            ['name' => 'Cleaner',      'icon' => 'fa-solid fa-broom'],
        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);

            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $category['name'], 'icon' => $category['icon']]
            );
        }
    }
}
