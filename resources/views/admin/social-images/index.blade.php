@extends('layouts.admin')

@section('title', 'Social image manager | Hibat Apparels Ltd.')

@section('content')
    <div class="grid gap-8">
        <div>
            <span class="eyebrow">Admin</span>
            <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Social images</h1>
            <p class="mt-2 text-sm text-ink/55">Upload a photo and assign it to a Social category.</p>
        </div>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        <section class="rounded-3xl border border-brand-900/10 bg-white p-5 shadow-card sm:p-8">
            <h2 class="font-display text-xl font-semibold text-brand-950">Upload image</h2>

            <form method="POST" action="{{ route('admin.social-images.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 sm:grid-cols-2">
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

                <div class="sm:col-span-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Upload image
                    </button>
                </div>
            </form>
        </section>

        <section>
            <div class="mb-4 flex items-end justify-between gap-4">
                <h2 class="font-display text-xl font-semibold text-brand-950">Recent uploads</h2>
                <p class="text-xs text-ink/50">{{ $images->total() }} total</p>
            </div>

            @if ($images->isNotEmpty())
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($images as $image)
                        <article class="overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
                            <img
                                id="social-image-preview-{{ $image->id }}"
                                src="{{ $image->publicUrl() }}"
                                alt="{{ $image->category->label() }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-4/3 w-full object-cover"
                            >
                            <div class="flex items-center justify-between gap-3 px-4 py-3">
                                <div>
                                    <span class="text-sm font-semibold text-brand-950">{{ $image->category->label() }}</span>
                                    <time class="mt-1 block text-xs text-ink/50" datetime="{{ $image->created_at->toAtomString() }}">
                                        {{ $image->created_at->format('M j, Y') }}
                                    </time>
                                </div>
                                <form
                                    method="POST"
                                    action="{{ route('admin.social-images.destroy', $image) }}"
                                    onsubmit="return confirm('Delete this image permanently?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="rounded-lg px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                            <form
                                method="POST"
                                action="{{ route('admin.social-images.update', $image) }}"
                                enctype="multipart/form-data"
                                class="grid gap-3 border-t border-brand-900/10 p-4"
                            >
                                @csrf
                                @method('PUT')
                                <label for="replacement-image-{{ $image->id }}" class="text-sm font-medium text-brand-950">
                                    Choose a replacement
                                </label>
                                <input
                                    id="replacement-image-{{ $image->id }}"
                                    name="image"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    required
                                    data-image-preview-input
                                    data-image-preview-target="social-image-preview-{{ $image->id }}"
                                    class="block w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-2.5 text-sm text-ink file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700"
                                >
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700"
                                >
                                    Replace image
                                </button>
                            </form>
                        </article>
                    @endforeach
                </div>

                <div class="mt-7">
                    {{ $images->onEachSide(1)->links() }}
                </div>
            @else
                <p class="rounded-2xl border border-brand-900/10 bg-white px-5 py-8 text-center text-sm text-ink/60">
                    No images added yet.
                </p>
            @endif
        </section>
    </div>
@endsection
