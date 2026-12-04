@extends('layouts.app')

@section('title', 'Social | Hibat Apparels Ltd.')
@section('meta_description', 'Explore office activities, buyer visits and tours at Hibat Apparels.')

@section('content')
    <x-page-hero
        title="Social."
        eyebrow="Life at Hibat"
        current="Social"
        subtitle="Moments from our workplace, visits and travels."
        image="images/about/team.jpg"
    />

    <section class="section">
        <div class="shell">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $item)
                    <a
                        href="{{ route('social.category', $item['category']->value) }}"
                        class="group block overflow-hidden rounded-3xl bg-white shadow-card"
                    >
                        <div class="overflow-hidden">
                            <img
                                src="{{ $item['cover_path'] ? Storage::disk('public')->url($item['cover_path']) : asset($item['category']->placeholderImage()) }}"
                                alt="{{ $item['category']->label() }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-4/3 w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        </div>
                        <h2 class="px-5 py-4 font-display text-xl font-semibold text-brand-950">
                            {{ $item['category']->label() }}
                        </h2>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
