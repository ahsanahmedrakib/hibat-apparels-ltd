@extends('layouts.app')

@section('title', 'Social Activity | Hibat Apparels Ltd.')
@section('meta_description', 'Explore office activities, buyer visits and tours at Hibat Apparels.')

@section('content')
    <x-page-hero
        title="Social Activity."
        eyebrow="Life at Hibat"
        current="Social Activity"
        subtitle="Moments from our workplace, visits and travels."
        image="images/about/team.jpg"
    />

    <section class="section">
        <div class="shell">
            @if ($categories->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories as $item)
                        <a
                            href="{{ route('social.category', $item['category']->value) }}"
                            class="group block overflow-hidden rounded-3xl bg-white shadow-card"
                        >
                            <div class="overflow-hidden">
                                <img
                                    src="{{ $item['cover_url'] }}"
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
            @else
                <p class="rounded-2xl border border-brand-900/10 bg-white px-5 py-8 text-center text-sm text-ink/60">
                    No images have been added yet.
                </p>
            @endif
        </div>
    </section>
@endsection
