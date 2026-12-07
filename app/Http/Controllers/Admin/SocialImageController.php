<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SocialCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReplaceSocialImageRequest;
use App\Http\Requests\Admin\StoreSocialImageRequest;
use App\Models\SocialImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SocialImageController extends Controller
{
    use ManagesContentImages;

    public function index(): View
    {
        $images = SocialImage::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.social-images.index', [
            'images' => $images,
        ]);
    }

    public function create(): View
    {
        return view('admin.social-images.create', [
            'categories' => SocialCategory::cases(),
        ]);
    }

    public function edit(SocialImage $socialImage): View
    {
        return view('admin.social-images.edit', [
            'image' => $socialImage,
        ]);
    }

    public function store(StoreSocialImageRequest $request): RedirectResponse
    {
        $category = SocialCategory::from($request->validated('category'));
        $path = $this->storeUploadedImage($request->file('image'), $category->value, 'social');

        SocialImage::query()->create([
            'category' => $category,
            'path' => $path,
            'uploaded_by' => $request->user()->getAuthIdentifier(),
        ]);

        return redirect()
            ->route('admin.social-images.index')
            ->with('success', $category->label().' image uploaded successfully.');
    }

    public function update(ReplaceSocialImageRequest $request, SocialImage $socialImage): RedirectResponse
    {
        $path = $this->storeUploadedImage($request->file('image'), $socialImage->category->value, 'social');

        $previousLocation = $this->storedImageLocation($socialImage);

        DB::transaction(function () use ($path, $previousLocation, $socialImage): void {
            $socialImage->path = $path;

            if (! $socialImage->save()) {
                throw new RuntimeException('Unable to update the social image record.');
            }

            $previousDisk = Storage::disk($previousLocation['disk']);

            if (
                $previousDisk->exists($previousLocation['path'])
                && ! $previousDisk->delete($previousLocation['path'])
            ) {
                throw new RuntimeException('Unable to delete the previous social image file.');
            }
        });

        return redirect()
            ->route('admin.social-images.index')
            ->with('success', 'Social image replaced successfully.');
    }

    public function destroy(SocialImage $socialImage): RedirectResponse
    {
        $storageLocation = $this->storedImageLocation($socialImage);

        DB::transaction(function () use ($socialImage, $storageLocation): void {
            if (! $socialImage->delete()) {
                throw new RuntimeException('Unable to delete the social image record.');
            }

            $disk = Storage::disk($storageLocation['disk']);

            if ($disk->exists($storageLocation['path']) && ! $disk->delete($storageLocation['path'])) {
                throw new RuntimeException('Unable to delete the social image file.');
            }
        });

        return redirect()
            ->route('admin.social-images.index')
            ->with('success', 'Social image deleted successfully.');
    }

    /**
     * @return array{disk: string, path: string}
     */
    private function storedImageLocation(SocialImage $socialImage): array
    {
        $storagePath = $socialImage->storagePath();

        if (Storage::disk('social')->exists($storagePath)) {
            return ['disk' => 'social', 'path' => $storagePath];
        }

        if (
            $storagePath !== $socialImage->path
            && Storage::disk('public')->exists($socialImage->path)
        ) {
            return ['disk' => 'public', 'path' => $socialImage->path];
        }

        return ['disk' => 'social', 'path' => $storagePath];
    }
}
