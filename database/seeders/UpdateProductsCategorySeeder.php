<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class UpdateProductsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Map old category names to new category IDs
        $categoryMap = [
            'Beverages' => Category::where('name', 'Beverages')->first()?->id,
            'Snacks' => Category::where('name', 'Snacks')->first()?->id,
            'Food' => Category::where('name', 'Food')->first()?->id,
            'Dairy' => Category::where('name', 'Dairy')->first()?->id,
            'Hygiene' => Category::where('name', 'Hygiene')->first()?->id,
        ];

        // Update all products
        foreach ($categoryMap as $oldCategory => $newCategoryId) {
            if ($newCategoryId) {
                Product::where('category', $oldCategory)
                    ->update(['category_id' => $newCategoryId]);
            }
        }
    }
}
