<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('site.products') as $index => $categoryData) {
            $category = ProductCategory::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'icon' => $categoryData['icon'],
                    'image' => $categoryData['image'],
                    'summary' => $categoryData['summary'],
                    'children' => $categoryData['children'],
                    'highlights' => $categoryData['highlights'],
                    'sort_order' => $index,
                    'is_active' => true,
                ],
            );

            foreach ($categoryData['children'] as $childIndex => $child) {
                Product::query()->updateOrCreate(
                    ['slug' => Str::slug($category->slug.'-'.$child)],
                    [
                        'product_category_id' => $category->id,
                        'name' => $child,
                        'image' => $category->image,
                        'sort_order' => $childIndex,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
