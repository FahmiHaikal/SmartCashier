<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Beverages',
                'icon' => '🥤',
                'description' => 'Soft drinks, juices, water, and other beverages',
            ],
            [
                'name' => 'Snacks',
                'icon' => '🍿',
                'description' => 'Chips, crackers, and other snack items',
            ],
            [
                'name' => 'Food',
                'icon' => '🍜',
                'description' => 'Instant noodles, canned food, and ready-to-eat meals',
            ],
            [
                'name' => 'Dairy',
                'icon' => '🥛',
                'description' => 'Milk, yogurt, cheese, and dairy products',
            ],
            [
                'name' => 'Hygiene',
                'icon' => '🧼',
                'description' => 'Personal care and hygiene products',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
