@extends('layouts.admin')

@section('title', 'Replace social image | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.social-images.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 transition hover:text-brand-950">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to social images
        </a>

        <div class="mt-5">
            <span class="eyebrow">Content</span>
            <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Replace image</h1>
            <p class="mt-2 text-sm text-ink/55">Upload a new photo for the {{ $image->category->label() }} category.</p>
        </div>

        <section class="mt-7 rounded-3xl border border-brand-900/10 bg-white p-5 shadow-card sm:p-8">
            <img
                id="social-image-preview"
                src="{{ $image->publicUrl() }}"
                alt="{{ $image->category->label() }}"
                class="max-h-64 w-full rounded-2xl object-contain"
            >

            <form method="POST" action="{{ route('admin.social-images.update', $image) }}" enctype="multipart/form-data" class="mt-6 grid gap-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-brand-950">Replacement image</label>
                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                        data-image-preview-input
                        data-image-preview-target="social-image-preview"
                        class="block w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-2.5 text-sm text-ink file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700"
                    >
                    <p class="mt-2 text-xs text-ink/50">JPG, PNG or WebP, up to 10 MB. The current file will be deleted after the replacement is saved.</p>
                    @error('image')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-brand-900/10 pt-5">
                    <a href="{{ route('admin.social-images.index') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold text-ink/60 transition hover:bg-brand-50 hover:text-brand-950">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Replace image
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
