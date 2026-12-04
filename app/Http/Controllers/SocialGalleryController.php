<?php

namespace App\Http\Controllers;

use App\Enums\SocialCategory;
use App\Models\SocialImage;
use Database\Seeders\SocialImageSeeder;
use Illuminate\Contracts\View\View;

class SocialGalleryController extends Controller
{
    public function __construct(private SocialImageSeeder $socialImageSeeder) {}

    public function index(): View
    {
        $this->seedSocialImagesWhenEmpty();

        $categories = collect(SocialCategory::cases())->map(function (SocialCategory $category): array {
            $coverImage = SocialImage::query()
                ->where('category', $category->value)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            return [
                'category' => $category,
                'cover_url' => $coverImage?->publicUrl(),
                // Older cached cPanel views may still read this key during manual updates.
                'cover_path' => null,
            ];
        });

        return view('social.index', ['categories' => $categories]);
    }

    public function show(string $category): View
    {
        $socialCategory = SocialCategory::tryFrom($category);

        abort_if($socialCategory === null, 404);

        $this->seedSocialImagesWhenEmpty();

        $images = SocialImage::query()
            ->where('category', $socialCategory->value)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('social.show', [
            'category' => $socialCategory,
            'images' => $images,
        ]);
    }

    private function seedSocialImagesWhenEmpty(): void
    {
        if (! SocialImage::query()->exists()) {
            $this->socialImageSeeder->run();
        }
    }
}
