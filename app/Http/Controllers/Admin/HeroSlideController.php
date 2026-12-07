<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HeroSlideController extends Controller
{
    use ManagesContentImages;

    public function index(): View
    {
        return view('admin.hero-slides.index', [
            'slides' => HeroSlide::query()->ordered()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.create', [
            'nextSortOrder' => (int) HeroSlide::query()->max('sort_order') + 1,
        ]);
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'hero', 'content');
        $data['sort_order'] = $data['sort_order'] ?? (int) HeroSlide::query()->max('sort_order') + 1;
        $data['is_active'] = $request->boolean('is_active');

        HeroSlide::query()->create($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide created successfully.');
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = 'images/content/'.$this->storeUploadedImage($request->file('image'), 'hero', 'content');
        }

        $data['is_active'] = $request->boolean('is_active');
        $previousImage = $heroSlide->image;

        $heroSlide->update($data);

        if (isset($data['image'])) {
            $this->deleteImage($previousImage);
        }

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide updated successfully.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->deleteImage($heroSlide->image);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide deleted successfully.');
    }
}
