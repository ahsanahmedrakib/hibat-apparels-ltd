<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductCategoryRequest;
use App\Http\Requests\Admin\UpdateProductCategoryRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    use ManagesContentImages;

    /**
     * Icon names supported by the product card component.
     *
     * @var array<int, string>
     */
    public const ICON_OPTIONS = [
        'outerwear',
        'workwear',
        'uniform',
        'jacket',
        'denim',
        'twill',
        'knit',
        'sock',
        'backpack',
        'accessories',
        'package',
    ];

    public function index(): View
    {
        return view('admin.product-categories.index', [
            'categories' => ProductCategory::query()->withCount('products')->ordered()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-categories.create', [
            'nextSortOrder' => (int) ProductCategory::query()->max('sort_order') + 1,
            'icons' => self::ICON_OPTIONS,
        ]);
    }

    public function edit(ProductCategory $productCategory): View
    {
        return view('admin.product-categories.edit', [
            'category' => $productCategory,
            'icons' => self::ICON_OPTIONS,
        ]);
    }

    public function store(StoreProductCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'product-categories', 'content');
        $data['children'] = $this->parseLines($data['children'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? (int) ProductCategory::query()->max('sort_order') + 1;
        $data['is_active'] = $request->boolean('is_active');

        ProductCategory::query()->create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Product category created successfully.');
    }

    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'product-categories', 'content');
        }

        $data['slug'] = $this->uniqueSlug($data['name'], $productCategory);
        $data['children'] = $this->parseLines($data['children'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $previousImage = $productCategory->image;

        $productCategory->update($data);

        if (isset($data['image'])) {
            $this->deleteImage($previousImage);
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Product category updated successfully.');
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->products()->each(function (Product $product): void {
            $this->deleteImage($product->image);
        });
        $this->deleteImage($productCategory->image);
        $productCategory->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Product category deleted successfully.');
    }

    /**
     * @return array<int, string>
     */
    private function parseLines(?string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function uniqueSlug(string $name, ?ProductCategory $ignore = null): string
    {
        $base = Str::slug($name) ?: 'product-category';
        $slug = $base;
        $suffix = 2;

        while (ProductCategory::query()
            ->where('slug', $slug)
            ->when($ignore, fn (Builder $query): Builder => $query->whereKeyNot($ignore->getKey()))
            ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
