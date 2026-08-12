<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Electrician', 'slug' => 'electrician', 'icon' => 'fa-bolt'],
            ['name' => 'Plumber', 'slug' => 'plumber', 'icon' => 'fa-droplet'],
            ['name' => 'Carpenter', 'slug' => 'carpenter', 'icon' => 'fa-hammer'],
            ['name' => 'Painter', 'slug' => 'painter', 'icon' => 'fa-paint-roller'],
            ['name' => 'AC Technician', 'slug' => 'ac-technician', 'icon' => 'fa-snowflake'],
            ['name' => 'Home Cleaning', 'slug' => 'home-cleaning', 'icon' => 'fa-broom'],
            ['name' => 'Washing Machine Repair', 'slug' => 'washing-machine-repair', 'icon' => 'fa-screwdriver-wrench'],
            ['name' => 'Movers & Packers', 'slug' => 'movers-packers', 'icon' => 'fa-truck'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
