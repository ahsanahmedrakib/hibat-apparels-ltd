<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ProductController extends Controller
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
        return view('admin.products.index', [
            'products' => Product::query()->ordered()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'nextSortOrder' => (int) Product::query()->max('sort_order') + 1,
            'icons' => self::ICON_OPTIONS,
        ]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'icons' => self::ICON_OPTIONS,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'products', 'content');
        $data['children'] = $this->parseLines($data['children'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? (int) Product::query()->max('sort_order') + 1;
        $data['is_active'] = $request->boolean('is_active');

        Product::query()->create($data);

        return redirect()
            ->route('admin.products.index')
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
        $data['children'] = $this->parseLines($data['children'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $previousImage = $product->image;

        $product->update($data);

        if (isset($data['image'])) {
            $this->deleteImage($previousImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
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
