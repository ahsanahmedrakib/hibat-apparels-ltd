@extends('layouts.app')

@section('title', $category->name.' | Hibat Apparels Ltd.')
@section('meta_description', $category->summary ?: 'Explore '.$category->name.' manufactured by Hibat Apparels Ltd.')

@section('content')
    <x-page-hero
        :title="$category->name"
        eyebrow="Product category"
        :current="$category->name"
        :subtitle="$category->summary"
        :image="$category->image"
    />

    <section class="section">
        <div class="shell">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-heading
                    eyebrow="Gallery"
                    :title="'Products in '.$category->name"
                    description="Browse the products we manufacture in this category. Every item can be tailored to your fabric, fit and branding requirements."
                />

                <x-button :href="route('products')" variant="outline" size="md" class="shrink-0">
                    All categories
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </x-button>
            </div>

            @if ($products->isNotEmpty())
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <article class="group overflow-hidden rounded-3xl bg-white shadow-card">
                            <div class="overflow-hidden">
                                <img
                                    src="{{ asset($product->image) }}"
                                    alt="{{ $product->name }} manufactured by {{ config('site.name') }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            </div>
                            <div class="px-5 py-4">
                                <h2 class="font-display text-lg font-semibold text-brand-950">{{ $product->name }}</h2>
                                @if ($product->description)
                                    <p class="mt-1 line-clamp-2 text-sm leading-relaxed text-ink/55">{{ $product->description }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @elseif (! empty($category->children))
                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($category->children as $child)
                        <article class="group overflow-hidden rounded-3xl bg-white shadow-card">
                            <div class="overflow-hidden">
                                <img
                                    src="{{ asset($category->image) }}"
                                    alt="{{ $child }} manufactured by {{ config('site.name') }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            </div>
                            <div class="px-5 py-4">
                                <h2 class="font-display text-lg font-semibold text-brand-950">{{ $child }}</h2>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-3xl border border-brand-900/10 bg-white px-6 py-16 text-center shadow-card">
                    <h2 class="font-display text-xl font-semibold text-brand-950">Products coming soon</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink/55">
                        We are preparing the gallery for this category. In the meantime, get in touch and we will share samples and capabilities.
                    </p>
                    <x-button :href="route('contact')" size="md" class="mt-6">
                        Contact us
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-button>
                </div>
            @endif
        </div>
    </section>
@endsection
