@php
    $category ??= null;
    $editing = $category !== null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-brand-950">Name</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $category?->name) }}"
            required
            maxlength="120"
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
        @error('name')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="icon" class="mb-2 block text-sm font-medium text-brand-950">Icon</label>
        <select
            id="icon"
            name="icon"
            required
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
            @foreach ($icons as $icon)
                <option value="{{ $icon }}" @selected(old('icon', $category?->icon ?? 'package') === $icon)>{{ $icon }}</option>
            @endforeach
        </select>
        @error('icon')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="mb-2 block text-sm font-medium text-brand-950">Sort order</label>
        <input
            id="sort_order"
            name="sort_order"
            type="number"
            min="0"
            max="9999"
            value="{{ old('sort_order', $category?->sort_order ?? $nextSortOrder ?? 0) }}"
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
        @error('sort_order')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="children" class="mb-2 block text-sm font-medium text-brand-950">Sub-category labels</label>
        <textarea
            id="children"
            name="children"
            rows="3"
            maxlength="2000"
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >{{ old('children', implode("\n", $category?->children ?? [])) }}</textarea>
        <p class="mt-2 text-xs text-ink/50">One per line. Shown as a short preview on the category card.</p>
        @error('children')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="mb-2 block text-sm font-medium text-brand-950">
            Image{{ $editing ? ' (leave empty to keep the current image)' : '' }}
        </label>
        <input
            id="image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
            @required(! $editing)
            data-image-preview-input
            data-image-preview-target="{{ $editing ? 'category-preview' : 'new-category-preview' }}"
            class="block w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-2.5 text-sm text-ink file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700"
        >
        <p class="mt-2 text-xs text-ink/50">JPG, PNG or WebP, up to 10 MB.</p>

        @if ($editing)
            <img
                id="category-preview"
                src="{{ asset($category->image) }}"
                alt="Current category image"
                class="mt-4 max-h-56 w-full rounded-2xl object-cover"
            >
        @else
            <img
                id="new-category-preview"
                alt="Selected image preview"
                class="hidden mt-4 max-h-56 w-full rounded-2xl object-cover"
            >
        @endif

        @error('image')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-brand-950">
            <input type="hidden" name="is_active" value="0">
            <input
                id="is_active"
                name="is_active"
                type="checkbox"
                value="1"
                @checked(old('is_active', $editing ? $category->is_active : true))
                class="size-4 rounded border-brand-900/20 text-brand-600 focus:ring-brand-600/30"
            >
            Show this category on the website
        </label>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-brand-900/10 pt-5 sm:col-span-2">
        <a href="{{ route('admin.categories.index') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold text-ink/60 transition hover:bg-brand-50 hover:text-brand-950">
            Cancel
        </a>
        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
            {{ $submitLabel }}
        </button>
    </div>
</form>
