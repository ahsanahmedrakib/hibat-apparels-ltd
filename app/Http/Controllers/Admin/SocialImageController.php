<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SocialCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSocialImageRequest;
use App\Models\SocialImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SocialImageController extends Controller
{
    public function index(): View
    {
        $images = SocialImage::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.social-images.index', [
            'categories' => SocialCategory::cases(),
            'images' => $images,
        ]);
    }

    public function store(StoreSocialImageRequest $request): RedirectResponse
    {
        $category = SocialCategory::from($request->validated('category'));
        $path = $request->file('image')->storePublicly($category->value, 'social');

        if ($path === false) {
            throw new RuntimeException('Unable to store the uploaded social image.');
        }

        SocialImage::query()->create([
            'category' => $category,
            'path' => $path,
            'uploaded_by' => $request->user()->getAuthIdentifier(),
        ]);

        return redirect()
            ->route('admin.social-images.index')
            ->with('success', $category->label().' image uploaded successfully.');
    }

    public function destroy(SocialImage $socialImage): RedirectResponse
    {
        $storagePath = $socialImage->storagePath();
        $disk = Storage::disk('social');

        if (! $disk->exists($storagePath) && $storagePath !== $socialImage->path) {
            $legacyDisk = Storage::disk('public');

            if ($legacyDisk->exists($socialImage->path)) {
                $disk = $legacyDisk;
                $storagePath = $socialImage->path;
            }
        }

        DB::transaction(function () use ($disk, $socialImage, $storagePath): void {
            if (! $socialImage->delete()) {
                throw new RuntimeException('Unable to delete the social image record.');
            }

            if ($disk->exists($storagePath) && ! $disk->delete($storagePath)) {
                throw new RuntimeException('Unable to delete the social image file.');
            }
        });

        return redirect()
            ->route('admin.social-images.index')
            ->with('success', 'Social image deleted successfully.');
    }
}
