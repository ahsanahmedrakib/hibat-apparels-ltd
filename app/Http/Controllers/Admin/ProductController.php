<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ManagesContentImages;

    public function index(Request $request): View
    {
        $selectedCategory = $request->integer('category') ?: null;

        return view('admin.products.index', [
            'products' => Product::query()
                ->with('category')
                ->when($selectedCategory, fn (Builder $query): Builder => $query->where('product_category_id', $selectedCategory))
                ->ordered()
                ->paginate(20)
                ->withQueryString(),
            'categories' => ProductCategory::query()->ordered()->get(),
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.products.create', [
            'categories' => ProductCategory::query()->ordered()->get(),
            'selectedCategoryId' => $request->integer('category') ?: null,
            'nextSortOrder' => (int) Product::query()->max('sort_order') + 1,
        ]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::query()->ordered()->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'products', 'content');
        $data['sort_order'] = $data['sort_order'] ?? (int) Product::query()->max('sort_order') + 1;
        $data['is_active'] = $request->boolean('is_active');

        Product::query()->create($data);

        return redirect()
            ->route('admin.products.index', ['category' => $data['product_category_id']])
            ->with('success', 'Product created successfully.');
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'products', 'content');
        }

        $data['slug'] = $this->uniqueSlug($data['name'], $product);
        $data['is_active'] = $request->boolean('is_active');
        $previousImage = $product->image;

        $product->update($data);

        if (isset($data['image'])) {
            $this->deleteImage($previousImage);
        }

        return redirect()
            ->route('admin.products.index', ['category' => $data['product_category_id']])
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $categoryId = $product->product_category_id;
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index', ['category' => $categoryId])
            ->with('success', 'Product deleted successfully.');
    }

    private function uniqueSlug(string $name, ?Product $ignore = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $suffix = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($ignore, fn (Builder $query): Builder => $query->whereKeyNot($ignore->getKey()))
            ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
