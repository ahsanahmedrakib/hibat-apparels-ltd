<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        return view('products', [
            'products' => ProductCategory::forDisplay(),
        ]);
    }

    public function show(string $slug): View
    {
        $category = ProductCategory::query()->active()->where('slug', $slug)->first()
            ?? ProductCategory::forDisplay()->firstWhere('slug', $slug);

        abort_if($category === null, 404);

        /** @var Collection<int, Product> $products */
        $products = $category->exists
            ? $category->products()->active()->ordered()->get()
            : collect();

        return view('product-category', [
            'category' => $category,
            'products' => $products,
        ]);
    }
}
