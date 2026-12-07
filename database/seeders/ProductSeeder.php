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
        foreach (config('site.products') as $index => $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'name' => $product['name'],
                    'icon' => $product['icon'],
                    'image' => $product['image'],
                    'summary' => $product['summary'],
                    'children' => $product['children'],
                    'highlights' => $product['highlights'],
                    'sort_order' => $index,
                    'is_active' => true,
                ],
            );
        }
    }
}
