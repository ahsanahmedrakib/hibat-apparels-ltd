<?php

namespace App\Http\Controllers;

use App\Enums\SocialCategory;
use App\Models\SocialImage;
use Illuminate\Contracts\View\View;

class SocialGalleryController extends Controller
{
    public function index(): View
    {
        $categories = collect(SocialCategory::cases())->map(function (SocialCategory $category): array {
            $coverImage = SocialImage::query()
                ->where('category', $category->value)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            return [
                'category' => $category,
                'cover_url' => $coverImage?->publicUrl(),
            ];
        })->filter(fn (array $item): bool => $item['cover_url'] !== null)->values();

        return view('social.index', ['categories' => $categories]);
    }

    public function show(string $category): View
    {
        $socialCategory = SocialCategory::tryFrom($category);

        abort_if($socialCategory === null, 404);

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
}
