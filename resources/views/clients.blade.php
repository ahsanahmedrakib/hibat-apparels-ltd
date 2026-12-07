@extends('layouts.app')

@section('title', 'Our Clients | Hibat Apparels Ltd.')
@section('meta_description', 'Brands and buying houses Hibat Apparels manufactures for, with products shipped to Denmark, Spain, the Middle East and Latin America.')

@section('content')
    @php
        $clients = config('site.clients');
        $destinations = config('site.destinations');
    @endphp

    <x-page-hero
        title="Our clients."
        eyebrow="Trusted partners"
        current="Client"
        subtitle="Brands and buying houses that trust Hibat Apparels with their collections."
        image="images/about/team.jpg"
    />

    <section class="section">
        <div class="shell">
            <x-section-heading
                eyebrow="Who we work with"
                title="Long-term partners, not one-off orders."
                description="From Scandinavian lifestyle labels to buying houses in the Middle East and Latin America, we build lasting relationships around consistent quality and clear communication."
            />

            <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($clients as $client)
                    <div class="reveal reveal-up flex items-center gap-4 rounded-2xl border border-brand-900/10 bg-white px-5 py-4 shadow-card" style="--reveal-delay: {{ ($loop->index % 3) * 80 }}ms">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600">
                            <x-icon name="handshake" class="h-5 w-5" />
                        </span>
                        <p class="font-display text-base font-semibold text-brand-950">{{ $client }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-white">
        <div class="shell">
            <x-section-heading
                eyebrow="Where we ship"
                title="Destination countries."
                description="Our products reach customers across four main regions. Destination Country: Denmark, Spain, Middle East and Latin America."
            />

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($destinations as $destination)
                    <figure class="reveal reveal-up group relative overflow-hidden rounded-3xl bg-brand-950 shadow-card" style="--reveal-delay: {{ $loop->index * 80 }}ms">
                        <img
                            src="{{ asset($destination['image']) }}"
                            alt="{{ $destination['name'] }}"
                            loading="lazy"
                            decoding="async"
                            class="aspect-4/3 w-full object-cover opacity-85 transition duration-700 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-linear-to-t from-brand-950 via-brand-950/30 to-transparent"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-5">
                            <span class="text-[0.58rem] font-semibold tracking-[0.2em] text-brand-200 uppercase">Destination Country</span>
                            <p class="mt-1 font-display text-lg font-semibold text-white">{{ $destination['name'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endsection
