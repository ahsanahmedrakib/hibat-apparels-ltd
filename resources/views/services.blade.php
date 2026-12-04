@extends('layouts.app')

@section('title', 'Our Services | Hibat Apparels Ltd.')
@section('meta_description', 'Explore the Hibat Apparels Ltd. services: FreshOrder programmes and surplus/stocklot export.')

@section('content')
    @php
        $serviceGroups = config('site.service_groups');
    @endphp

    <x-page-hero
        title="Our services."
        eyebrow="How we work"
        current="Our services"
        image="images/about/factory.jpg"
    />

    @foreach ($serviceGroups as $group)
        <section id="{{ $group['slug'] }}" class="section scroll-mt-32 {{ $loop->even ? 'bg-white' : '' }}">
            <div class="shell">
                <x-section-heading eyebrow="Our services" :title="$group['label']" />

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
    @endforeach

    <x-cta
        title="Ready to start your programme?"
        description="Tell us what you need and our team will come back with a clear plan."
    />
@endsection
