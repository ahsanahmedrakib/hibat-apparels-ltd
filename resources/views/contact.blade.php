@extends('layouts.app')

@section('title', 'Contact Us | Hibat Apparels Ltd.')
@section('meta_description', 'Contact Hibat Apparels Ltd. about product development, quotations or partnerships. Our team replies within one business day.')

@section('content')
    @php
        $locations = config('site.locations');
        $subjects = config('site.contact_subjects');
    @endphp

    <x-page-hero
        title="Contact us."
        eyebrow="Start a conversation"
        current="Contact"
        subtitle="Tell us about your next collection, your target price or the category you want to develop. We will get back to you with a clear answer."
        image="images/about/hero-2.jpg"
    />

    <section class="section relative overflow-hidden">
        <div class="absolute inset-y-0 right-0 w-1/2 pattern-dots opacity-40"></div>

        <div class="shell relative grid gap-12 lg:grid-cols-12 lg:gap-14">
            <div class="reveal reveal-left lg:col-span-5">
                <x-section-heading
                    eyebrow="Get in touch"
                    title="Do you have a question? Write us a message."
                    description="Whether you need a quotation, a sample or advice on materials, our team in Dhaka is ready to help."
                />

                <div class="mt-8 space-y-3">
                    <a href="mailto:{{ config('site.email') }}" class="group flex items-start gap-4 rounded-2xl border border-brand-900/10 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-600/30 hover:shadow-soft">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                            <x-icon name="mail" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/40 uppercase">Email</p>
                            <p class="mt-1 text-sm font-semibold text-brand-950">{{ config('site.email') }}</p>
                            <p class="mt-0.5 text-xs text-ink/45">We reply within one business day.</p>
                        </div>
                    </a>

                    <div class="flex items-start gap-4 rounded-2xl border border-brand-900/10 bg-white p-4 shadow-sm">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon name="clock" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/40 uppercase">Opening hours</p>
                            <p class="mt-1 text-sm text-ink/65">{{ config('site.hours') }}</p>
                        </div>
                    </div>

                    @foreach ($locations as $location)
                        <div class="flex items-start gap-4 rounded-2xl border border-brand-900/10 bg-white p-4 shadow-sm">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                <x-icon :name="$location['icon']" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/40 uppercase">{{ $location['label'] }}</p>
                                <p class="mt-1 text-sm font-semibold text-brand-950">{{ $location['city'] }}, {{ $location['country'] }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink/50">{{ $location['address'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="reveal reveal-right lg:col-span-7">
                <div id="contact-form" class="scroll-mt-28 rounded-4xl border border-brand-900/10 bg-white p-6 shadow-card sm:p-8 lg:p-10">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[0.62rem] font-semibold tracking-[0.2em] text-brand-500 uppercase">Send a message</p>
                            <h2 class="mt-2 font-display text-2xl font-semibold text-brand-950 sm:text-3xl">Tell us about your project.</h2>
                        </div>
                        <span class="hidden h-12 w-12 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-600 sm:grid">
                            <x-icon name="send" class="h-5 w-5" />
                        </span>
                    </div>

                    @if (session('success'))
                        <div role="status" data-success class="mt-6 flex items-start gap-3 rounded-2xl border border-brand-600/20 bg-brand-50 p-4 text-sm text-brand-800">
                            <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" />
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" data-form-errors class="mt-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <x-icon name="close" class="mt-0.5 h-5 w-5 shrink-0" />
                            Please check the highlighted fields and try again.
                        </div>
                    @endif

                    <div data-ajax-feedback class="mt-6 hidden" aria-live="polite"></div>

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-7" data-submit-form>
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="text-xs font-semibold text-brand-950">
                                    Full name <span class="text-brand-500">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="name"
                                    placeholder="Your name"
                                    @class(['field mt-2', 'field-error' => $errors->has('name')])
                                >
                                @error('name')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="text-xs font-semibold text-brand-950">
                                    Email address <span class="text-brand-500">*</span>
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="you@company.com"
                                    @class(['field mt-2', 'field-error' => $errors->has('email')])
                                >
                                @error('email')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="text-xs font-semibold text-brand-950">Phone <span class="font-normal text-ink/35">(optional)</span></label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    autocomplete="tel"
                                    placeholder="+880 ..."
                                    @class(['field mt-2', 'field-error' => $errors->has('phone')])
                                >
                                @error('phone')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subject" class="text-xs font-semibold text-brand-950">
                                    Subject <span class="text-brand-500">*</span>
                                </label>
                                <select
                                    id="subject"
                                    name="subject"
                                    required
                                    @class(['field mt-2 bg-white', 'field-error' => $errors->has('subject')])
                                >
                                    <option value="" disabled @selected(! old('subject'))>Select a subject</option>
                                    @foreach ($subjects as $subject)
                                        <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                                    @endforeach
                                </select>
                                @error('subject')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5">
                            <label for="message" class="text-xs font-semibold text-brand-950">
                                Message <span class="text-brand-500">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                required
                                placeholder="Tell us about the product, quantities, target market and timeline..."
                                @class(['field mt-2 resize-y', 'field-error' => $errors->has('message')])
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-button type="submit" size="lg" class="mt-6 w-full">
                            <span data-submit-spinner class="hidden h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span>
                            <span data-submit-label>Send message</span>
                            <x-icon name="send" class="h-4 w-4" />
                        </x-button>

                        <p class="mt-4 flex items-start gap-2 text-[0.68rem] leading-relaxed text-ink/45">
                            <x-icon name="shield" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-500" />
                            We will only use your details to respond to this enquiry - never for unrelated marketing.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-14 sm:py-16">
        <div class="shell">
            <div class="grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['01', 'We read your message', 'A real person from our team reviews your enquiry and routes it to the right specialist.'],
                    ['02', 'We reply quickly', 'Expect a response within one business day with next steps, questions or a quotation.'],
                    ['03', 'We move to samples', 'Once the brief is clear, we arrange swatches, samples and a production timeline.'],
                ] as $step)
                    <div class="reveal reveal-up rounded-3xl border border-brand-900/10 bg-cream p-6" style="--reveal-delay: {{ $loop->index * 90 }}ms">
                        <span class="font-display text-sm font-bold text-brand-500">{{ $step[0] }}</span>
                        <h2 class="mt-3 font-display text-lg font-semibold text-brand-950">{{ $step[1] }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink/55">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="locations" class="scroll-mt-28 border-b border-brand-900/5 bg-white py-12 sm:py-14">
        <div class="shell grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-7">
                <x-section-heading
                    eyebrow="Four offices. One team."
                    title="Close to production. Close to you."
                    description="We coordinate design, manufacturing and delivery across Bangladesh, Pakistan and the United States, so your programme always has a local point of contact."
                />
            </div>
            <div class="lg:col-span-5 lg:pl-8">
                <div class="flex flex-wrap gap-2">
                    @foreach ($locations as $location)
                        <a href="#{{ $location['slug'] }}" class="inline-flex items-center gap-2 rounded-full border border-brand-900/10 px-3.5 py-2 text-[0.7rem] font-medium text-ink/65 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white">
                            <x-icon :name="$location['icon']" class="h-3.5 w-3.5" />
                            {{ $location['label'] }}
                        </a>
                    @endforeach
                </div>
                <a href="mailto:{{ config('site.email') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-700 transition hover:text-brand-900">
                    <x-icon name="mail" class="h-4 w-4" />
                    {{ config('site.email') }}
                </a>
            </div>
        </div>
    </section>

    @foreach ($locations as $location)
        @php
            $mapSrc = $location['embed'] ?? 'https://www.google.com/maps?q='.urlencode($location['map']).'&output=embed';
        @endphp

        <section id="{{ $location['slug'] }}" class="section scroll-mt-28 {{ $loop->even ? 'bg-white' : '' }}">
            <div class="shell grid gap-10 lg:grid-cols-2 lg:items-stretch lg:gap-14">
                <div class="reveal reveal-left flex flex-col justify-center">
                    <span class="eyebrow">{{ $location['label'] }}</span>
                    <h2 class="mt-4 font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl">
                        {{ $location['city'] }}
                    </h2>
                    <p class="mt-1 text-sm font-medium text-brand-600">{{ $location['country'] }}</p>

                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-brand-900/10 bg-white p-4 shadow-sm">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon name="map-pin" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/40 uppercase">Address</p>
                            <p class="mt-1 text-sm leading-relaxed text-ink/70">{{ $location['address'] }}</p>
                        </div>
                    </div>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-ink/60">{{ $location['note'] }}</p>

                    <div class="mt-5 flex flex-wrap gap-1.5">
                        @foreach ($location['roles'] as $role)
                            <span class="rounded-full bg-brand-50 px-3 py-1.5 text-[0.65rem] font-medium text-brand-700">{{ $role }}</span>
                        @endforeach
                    </div>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <x-button :href="route('contact').'#contact-form'" size="md">
                            Contact this office
                            <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
                        </x-button>
                        <a
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($location['map']) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full border border-brand-600/25 px-6 py-3 text-sm font-semibold text-brand-700 transition hover:border-brand-600 hover:bg-brand-50"
                        >
                            Open in Google Maps
                            <x-icon name="external" class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                <div class="reveal reveal-right overflow-hidden rounded-4xl border border-brand-900/10 bg-white shadow-card">
                    <iframe
                        title="Map of the Hibat Apparels {{ $location['label'] }} in {{ $location['city'] }}"
                        src="{{ $mapSrc }}"
                        class="h-full min-h-75 w-full sm:min-h-95"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>
        </section>
    @endforeach

    <section class="relative overflow-hidden bg-brand-950">
        <div class="absolute inset-0 pattern-grid opacity-25"></div>
        <div class="absolute -top-24 right-1/4 h-64 w-64 rounded-full bg-brand-500/20 blur-3xl"></div>

        <div class="shell relative grid gap-8 py-14 sm:py-16 lg:grid-cols-3">
            <div class="reveal reveal-up">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500/20 text-brand-200">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
                <h2 class="mt-4 font-display text-lg font-semibold text-white">Opening hours</h2>
                <p class="mt-2 text-sm leading-relaxed text-white/55">{{ config('site.hours') }}</p>
            </div>

            <div class="reveal reveal-up" style="--reveal-delay: 90ms">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500/20 text-brand-200">
                    <x-icon name="mail" class="h-5 w-5" />
                </span>
                <h2 class="mt-4 font-display text-lg font-semibold text-white">Email us</h2>
                <a href="mailto:{{ config('site.email') }}" class="mt-2 inline-block text-sm text-white/55 transition hover:text-white">
                    {{ config('site.email') }}
                </a>
            </div>

            <div class="reveal reveal-up" style="--reveal-delay: 180ms">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-500/20 text-brand-200">
                    <x-icon name="users" class="h-5 w-5" />
                </span>
                <h2 class="mt-4 font-display text-lg font-semibold text-white">Planning a visit?</h2>
                <p class="mt-2 text-sm leading-relaxed text-white/55">Let us know in advance and we will arrange the right team for your meeting.</p>
            </div>
        </div>
    </section>

    <x-cta
        title="Let us meet, in person or online."
        description="Wherever you are, our team can join a call, share samples and walk you through production options."
        primaryLabel="Book a meeting"
        secondaryLabel="About us"
        :secondaryHref="route('about')"
    />
@endsection
