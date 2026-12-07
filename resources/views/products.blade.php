@extends('layouts.app')

@section('title', 'Our Products | Hibat Apparels Ltd.')
@section('meta_description', 'Explore Hibat Apparels product categories, including functional outerwear, workwear, uniforms, denim, knitwear, baby and kids wear.')

@section('content')
    @php
        $products = \App\Models\Product::forDisplay();
    @endphp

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
                    <article id="{{ $product->slug }}" class="group overflow-hidden rounded-3xl bg-white shadow-card">
                        <div class="overflow-hidden">
                            <img
                                src="{{ asset($product->image) }}"
                                alt="{{ $product->name }} manufactured by {{ config('site.name') }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        </div>
                        <h2 class="px-5 py-4 font-display text-lg font-semibold text-brand-950">
                            {{ $product->name }}
                        </h2>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
