<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Support\ImageStore;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['Tafuri HRMS', 'A smarter way to manage people, payroll, attendance, and everyday HR operations—all in one place.', 'tafuri-hrms.png', 2000],
            ['Tafuri ERP', 'Unify sales, inventory, procurement, and finance in one platform.', 'tafuri-erp-mockup.png', 1600],
        ];

        foreach ($products as $i => [$name, $description, $file, $width]) {
            if (Product::where('name', $name)->exists()) {
                continue;
            }

            Product::create([
                'name' => $name,
                'short_description' => $description,
                'image' => ImageStore::store(base_path("design/assets/products/{$file}"), 'products', $width, null, 80, $name),
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
