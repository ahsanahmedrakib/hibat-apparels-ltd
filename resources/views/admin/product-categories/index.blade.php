@extends('layouts.admin')

@section('title', 'Product categories | Hibat Apparels Ltd.')

@section('content')
    <div class="grid gap-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="eyebrow">Content</span>
                <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Product categories</h1>
                <p class="mt-2 text-sm text-ink/55">Manage the categories shown across the website and the products inside them.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex w-fit items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                Add category
            </a>
        </div>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        <section class="overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
            @if ($categories->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] divide-y divide-brand-900/10 text-left">
                        <thead class="bg-brand-50/70">
                            <tr>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Category</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Sub-category labels</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Products</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Order</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Status</th>
                                <th scope="col" class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-ink/55">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-900/10">
                            @foreach ($categories as $category)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <img
                                                src="{{ asset($category->image) }}"
                                                alt=""
                                                loading="lazy"
                                                decoding="async"
                                                class="size-12 shrink-0 rounded-lg object-cover"
                                            >
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-brand-950">{{ $category->name }}</p>
                                                <p class="mt-0.5 text-xs text-ink/50">Added {{ $category->created_at->format('M j, Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-ink/70">
                                        {{ implode(', ', $category->children ?? []) ?: 'None' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 transition hover:text-brand-950">
                                            {{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-ink/70">{{ $category->sort_order }}</td>
                                    <td class="px-5 py-4">
                                        @if ($category->is_active)
                                            <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-brand-700">Active</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-red-700">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                Products
                                            </a>
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                Edit
                                            </a>
                                            @can('delete-content')
                                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category and all of its products permanently?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-brand-900/10 px-5 py-4">
                    {{ $categories->onEachSide(1)->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                        <svg aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"></path>
                            <path d="m4 7.5 8 4.5 8-4.5M12 12v9"></path>
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-950">No product categories yet</h2>
                    <p class="mt-1 text-sm text-ink/55">The website falls back to the bundled defaults until you add one.</p>
                    <a href="{{ route('admin.categories.create') }}" class="mt-5 inline-flex items-center justify-center rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Add your first category
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection
