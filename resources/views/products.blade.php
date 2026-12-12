@extends('layouts.app')

@section('title', 'Our Products | Hibat Apparels Ltd.')
@section('meta_description', 'Explore Hibat Apparels product categories, including functional outerwear, workwear, uniforms, denim, knitwear, baby and kids wear.')

@section('content')
    <x-page-hero
        title="Our products."
        eyebrow="Product portfolio"
        current="Our products"
        subtitle="Explore our product categories."
        image="images/products/functional-outerwear.jpg"
    />

    <section class="section">
        <div class="shell">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <a
                        href="{{ route('products.show', $product->slug) }}"
                        class="group overflow-hidden rounded-3xl bg-white shadow-card transition hover:shadow-xl"
                    >
                        <div class="overflow-hidden">
                            <img
                                src="{{ asset($product->image) }}"
                                alt="{{ $product->name }} manufactured by {{ config('site.name') }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        </div>
                        <div class="flex items-center justify-between gap-3 px-5 py-4">
                            <div class="min-w-0">
                                <h2 class="truncate font-display text-lg font-semibold text-brand-950">
                                    {{ $product->name }}
                                </h2>
                                @if (! empty($product->children))
                                    <p class="mt-1 line-clamp-1 text-xs text-ink/55">
                                        {{ implode(' · ', $product->children) }}
                                    </p>
                                @endif
                            </div>
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-700 transition group-hover:bg-brand-600 group-hover:text-white">
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
