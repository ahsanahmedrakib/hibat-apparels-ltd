<?php

namespace App\Models;

use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class HeroSlide extends Model
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    protected $fillable = [
        'eyebrow',
        'title',
        'image',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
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
     * @return array<int, string>
     */
    public function titleLines(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $this->title) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Active slides from the database, falling back to the bundled configuration.
     *
     * @return Collection<int, self>
     */
    public static function forDisplay(): Collection
    {
        if (static::query()->exists()) {
            return static::query()->active()->ordered()->get();
        }

        return collect(config('site.hero_slides'))->values()->map(fn (array $slide, int $index): self => new static([
            'eyebrow' => $slide['eyebrow'],
            'title' => collect($slide['title_lines'])->pluck('text')->implode("\n"),
            'image' => $slide['image'],
            'sort_order' => $index,
            'is_active' => true,
        ]));
    }
}
