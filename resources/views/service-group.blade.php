@extends('layouts.app')

@php
    $group = collect(config('site.service_groups'))->firstWhere('slug', $serviceGroup);

    abort_unless($group, 404);

    $otherGroup = collect(config('site.service_groups'))->first(fn (array $item): bool => $item['slug'] !== $group['slug']);
@endphp

@section('title', $group['label'].' | Hibat Apparels Ltd.')
@section('meta_description', $group['description'])

@section('content')
    <x-page-hero
        title="{{ $group['label'] }}."
        eyebrow="Our services"
        current="{{ $group['label'] }}"
        subtitle="{{ $group['description'] }}"
        image="images/about/factory.jpg"
    />

    <section class="section">
        <div class="shell">
            <x-section-heading
                eyebrow="What we offer"
                title="Services under {{ $group['label'] }}."
                description="Every item below is handled by our team, with clear milestones and a named contact."
            />

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($group['items'] as $service)
                    <article
                        class="reveal reveal-up group relative overflow-hidden rounded-3xl shadow-card"
                        style="--reveal-delay: {{ ($loop->index % 4) * 70 }}ms"
                    >
                        <img
                            src="{{ asset($service['image']) }}"
                            alt="{{ $service['name'] }}"
                            loading="lazy"
                            decoding="async"
                            class="aspect-4/3 w-full object-cover transition duration-700 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-linear-to-t from-brand-950/85 via-brand-950/20 to-transparent"></div>
                        <h3 class="absolute inset-x-0 bottom-0 p-5 font-display text-base font-semibold text-white">
                            {{ $service['name'] }}
                        </h3>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($otherGroup)
        <section class="pb-16 sm:pb-20 lg:pb-28">
            <div class="shell">
                <div class="flex flex-col items-start justify-between gap-4 rounded-3xl border border-brand-900/10 bg-white p-6 shadow-card sm:flex-row sm:items-center">
                    <div>
                        <p class="text-[0.6rem] font-semibold tracking-[0.2em] text-brand-500 uppercase">More services</p>
                        <p class="mt-1 font-display text-lg font-semibold text-brand-950">Explore {{ $otherGroup['label'] }}.</p>
                    </div>
                    <x-button :href="route('services.'.$otherGroup['slug'])" variant="outline" size="md">
                        View page
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                </div>
            </div>
        </section>
    @endif
@endsection
