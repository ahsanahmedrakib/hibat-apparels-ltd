@extends('layouts.admin')

@section('title', 'Upload social image | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.social-images.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 transition hover:text-brand-950">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to social images
        </a>

        <div class="mt-5">
            <span class="eyebrow">Content</span>
            <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Upload image</h1>
            <p class="mt-2 text-sm text-ink/55">Upload a photo and assign it to a Social category.</p>
        </div>

        <section class="mt-7 rounded-3xl border border-brand-900/10 bg-white p-5 shadow-card sm:p-8">
            <form method="POST" action="{{ route('admin.social-images.store') }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
                @csrf

                <div>
                    <label for="category" class="mb-2 block text-sm font-medium text-brand-950">Category</label>
                    <select
                        id="category"
                        name="category"
                        required
                        class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
                    >
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" @selected(old('category') === $category->value)>
                                {{ $category->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-brand-950">Image</label>
                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                        data-image-preview-input
                        data-image-preview-target="new-social-image-preview"
                        class="block w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-2.5 text-sm text-ink file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700"
                    >
                    <p class="mt-2 text-xs text-ink/50">JPG, PNG or WebP, up to 10 MB.</p>
                    <img
                        id="new-social-image-preview"
                        alt="Selected image preview"
                        class="hidden mt-4 max-h-64 w-full rounded-2xl object-contain"
                    >
                    @error('image')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-brand-900/10 pt-5 sm:col-span-2">
                    <a href="{{ route('admin.social-images.index') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold text-ink/60 transition hover:bg-brand-50 hover:text-brand-950">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Upload image
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
