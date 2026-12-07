<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'icon',
        'image',
        'summary',
        'children',
        'highlights',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'children' => 'array',
            'highlights' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Active products from the database, falling back to the bundled configuration.
     *
     * @return Collection<int, self>
     */
    public static function forDisplay(): Collection
    {
        if (static::query()->exists()) {
            return static::query()->active()->ordered()->get();
        }

        return collect(config('site.products'))->values()->map(fn (array $product, int $index): self => new static([
            ...$product,
            'sort_order' => $index,
            'is_active' => true,
        ]));
    }
}
