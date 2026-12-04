@extends('layouts.app')

@section('title', 'Page not found | '.config('site.name'))
@section('meta_description', 'The page you are looking for could not be found.')

@section('content')
    <section class="relative overflow-hidden bg-cream py-24 sm:py-28">
        <div class="absolute inset-0 pattern-grid opacity-10"></div>
        <div class="absolute -top-32 right-0 h-80 w-80 rounded-full bg-brand-200/50 blur-3xl"></div>
        <div class="absolute -bottom-40 left-0 h-96 w-96 rounded-full bg-brand-100/60 blur-3xl"></div>

        <div class="shell relative">
            <div class="mx-auto max-w-3xl text-center">
                <div class="mx-auto grid h-20 w-20 place-items-center rounded-4xl border border-brand-200 bg-white shadow-soft">
                    <span class="font-display text-3xl font-extrabold text-brand-600">404</span>
                </div>

                <p class="mt-8 text-xs font-semibold tracking-widest text-brand-600 uppercase">Page not found</p>
                <h1 class="mt-4 font-display text-4xl font-extrabold tracking-tight text-brand-950 sm:text-5xl">
                    This page has gone off the map.
                </h1>
                <p class="mx-auto mt-5 max-w-xl text-base leading-7 text-ink/60">
                    The page you're looking for may have moved or no longer exists. Head back to the homepage or get in touch with our team.
                </p>

                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <x-button :href="route('home')" size="md">
                        Back to home
                        <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                    </x-button>
                    <x-button :href="route('contact')" variant="outline" size="md">
                        Contact us
                    </x-button>
                </div>
            </div>
        </div>
    </section>
@endsection
