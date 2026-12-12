@php
    $product ??= null;
    $editing = $product !== null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid gap-5 sm:grid-cols-2">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="product_category_id" class="mb-2 block text-sm font-medium text-brand-950">Category</label>
        <select
            id="product_category_id"
            name="product_category_id"
            required
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
            <option value="" disabled>Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('product_category_id', $product?->product_category_id ?? $selectedCategoryId) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('product_category_id')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-brand-950">Name</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $product?->name) }}"
            required
            maxlength="120"
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
        @error('name')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-2 block text-sm font-medium text-brand-950">Description</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="2000"
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >{{ old('description', $product?->description) }}</textarea>
        <p class="mt-2 text-xs text-ink/50">Optional. Shown under the product name in the gallery.</p>
        @error('description')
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
            value="{{ old('sort_order', $product?->sort_order ?? $nextSortOrder ?? 0) }}"
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
        @error('sort_order')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="is_active" class="inline-flex items-center gap-2 text-sm font-medium text-brand-950">
            <input type="hidden" name="is_active" value="0">
            <input
                id="is_active"
                name="is_active"
                type="checkbox"
                value="1"
                @checked(old('is_active', $editing ? $product->is_active : true))
                class="size-4 rounded border-brand-900/20 text-brand-600 focus:ring-brand-600/30"
            >
            Show this product on the website
        </label>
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
            data-image-preview-target="{{ $editing ? 'product-preview' : 'new-product-preview' }}"
            class="block w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-2.5 text-sm text-ink file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand-700"
        >
        <p class="mt-2 text-xs text-ink/50">JPG, PNG or WebP, up to 10 MB.</p>

        @if ($editing)
            <img
                id="product-preview"
                src="{{ asset($product->image) }}"
                alt="Current product image"
                class="mt-4 max-h-56 w-full rounded-2xl object-cover"
            >
        @else
            <img
                id="new-product-preview"
                alt="Selected image preview"
                class="hidden mt-4 max-h-56 w-full rounded-2xl object-cover"
            >
        @endif

        @error('image')
            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-brand-900/10 pt-5 sm:col-span-2">
        <a href="{{ route('admin.products.index') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold text-ink/60 transition hover:bg-brand-50 hover:text-brand-950">
            Cancel
        </a>
        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
            {{ $submitLabel }}
        </button>
    </div>
</form>
