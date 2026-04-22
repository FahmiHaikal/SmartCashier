<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['sku' => 'BEV001', 'name' => 'Coca Cola 330ml', 'category' => 'Beverages', 'price' => 5000, 'stock' => 50],
            ['sku' => 'BEV002', 'name' => 'Aqua 600ml', 'category' => 'Beverages', 'price' => 3000, 'stock' => 100],
            ['sku' => 'SNK001', 'name' => 'Chitato Sapi Panggang', 'category' => 'Snacks', 'price' => 10000, 'stock' => 30],
            ['sku' => 'SNK002', 'name' => 'Oreo Original', 'category' => 'Snacks', 'price' => 8000, 'stock' => 25],
            ['sku' => 'FD001', 'name' => 'Indomie Goreng', 'category' => 'Food', 'price' => 3500, 'stock' => 80],
            ['sku' => 'FD002', 'name' => 'Indomie Soto', 'category' => 'Food', 'price' => 3500, 'stock' => 75],
            ['sku' => 'DRY001', 'name' => 'Susu Ultra Milk 1L', 'category' => 'Dairy', 'price' => 18000, 'stock' => 20],
            ['sku' => 'DRY002', 'name' => 'Yakult 5 Pack', 'category' => 'Dairy', 'price' => 12000, 'stock' => 15],
            ['sku' => 'HYG001', 'name' => 'Sabun Lifebuoy', 'category' => 'Hygiene', 'price' => 5500, 'stock' => 40],
            ['sku' => 'HYG002', 'name' => 'Pasta Gigi Pepsodent', 'category' => 'Hygiene', 'price' => 8500, 'stock' => 35],
            ['sku' => 'BEV003', 'name' => 'Teh Botol Sosro', 'category' => 'Beverages', 'price' => 4000, 'stock' => 60],
            ['sku' => 'SNK003', 'name' => 'Taro Net 160g', 'category' => 'Snacks', 'price' => 12000, 'stock' => 8],
            ['sku' => 'FD003', 'name' => 'Mie Sedaap Goreng', 'category' => 'Food', 'price' => 3500, 'stock' => 5],
            ['sku' => 'BEV004', 'name' => 'Fanta Orange 330ml', 'category' => 'Beverages', 'price' => 5000, 'stock' => 45],
            ['sku' => 'SNK004', 'name' => 'Beng Beng', 'category' => 'Snacks', 'price' => 2500, 'stock' => 90],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
