<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin | '.config('site.name'))</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-cream text-ink antialiased">
        @if (auth()->check())
            <div class="min-h-screen lg:grid lg:grid-cols-[17rem_minmax(0,1fr)]">
                <aside class="flex flex-col border-b border-brand-900/10 bg-brand-950 px-4 py-5 text-white sm:px-6 lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:px-5 lg:py-7">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-white text-sm font-bold text-brand-800">HA</span>
                        <span>
                            <span class="block font-display text-base font-semibold">Hibat Apparels</span>
                            <span class="mt-0.5 block text-xs text-white/55">{{ auth()->user()->is_admin ? 'Super admin workspace' : 'Admin workspace' }}</span>
                        </span>
                    </a>

                    <p class="mb-2 mt-7 px-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/40 lg:mt-10">Management</p>
                    <nav aria-label="Admin navigation" class="flex gap-2 overflow-x-auto pb-1 lg:flex-1 lg:flex-col lg:overflow-visible">
                        <a
                            href="{{ route('admin.social-images.index') }}"
                            @class([
                                'flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                                'bg-white/12 text-white' => request()->routeIs('admin.social-images.*'),
                                'text-white/65 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.social-images.*'),
                            ])
                            @if (request()->routeIs('admin.social-images.*')) aria-current="page" @endif
                        >
                            <svg aria-hidden="true" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <rect x="3.5" y="4" width="17" height="16" rx="2.5"></rect>
                                <circle cx="9" cy="10" r="1.5"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20.5 15-5-5L6 19"></path>
                            </svg>
                            Social gallery
                        </a>
                        <a
                            href="{{ route('admin.hero-slides.index') }}"
                            @class([
                                'flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                                'bg-white/12 text-white' => request()->routeIs('admin.hero-slides.*'),
                                'text-white/65 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.hero-slides.*'),
                            ])
                            @if (request()->routeIs('admin.hero-slides.*')) aria-current="page" @endif
                        >
                            <svg aria-hidden="true" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"></rect>
                                <path d="M3 15h18"></path>
                                <circle cx="8" cy="9.5" r="1.3"></circle>
                            </svg>
                            Hero slides
                        </a>
                        <a
                            href="{{ route('admin.categories.index') }}"
                            @class([
                                'flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                                'bg-white/12 text-white' => request()->routeIs('admin.categories.*'),
                                'text-white/65 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.categories.*'),
                            ])
                            @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif
                        >
                            <svg aria-hidden="true" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H9l2 2h7.5A2.5 2.5 0 0 1 21 9.5v7a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 16.5v-9Z"></path>
                            </svg>
                            Product categories
                        </a>
                        <a
                            href="{{ route('admin.products.index') }}"
                            @class([
                                'flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                                'bg-white/12 text-white' => request()->routeIs('admin.products.*'),
                                'text-white/65 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.products.*'),
                            ])
                            @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                        >
                            <svg aria-hidden="true" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"></path>
                                <path d="m4 7.5 8 4.5 8-4.5M12 12v9"></path>
                            </svg>
                            Products
                        </a>
                        <a
                            href="{{ route('admin.contact-messages.index') }}"
                            @class([
                                'flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                                'bg-white/12 text-white' => request()->routeIs('admin.contact-messages.*'),
                                'text-white/65 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.contact-messages.*'),
                            ])
                            @if (request()->routeIs('admin.contact-messages.*')) aria-current="page" @endif
                        >
                            <svg aria-hidden="true" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"></rect>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"></path>
                            </svg>
                            Contact messages
                        </a>
                        <a
                            href="{{ route('admin.users.index') }}"
                            @class([
                                'flex shrink-0 items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                                'bg-white/12 text-white' => request()->routeIs('admin.users.*'),
                                'text-white/65 hover:bg-white/8 hover:text-white' => ! request()->routeIs('admin.users.*'),
                            ])
                            @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                        >
                            <svg aria-hidden="true" class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <circle cx="9" cy="8" r="3"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20a6 6 0 0 1 12 0"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 5.2A3 3 0 0 1 16 11m1 3a5 5 0 0 1 4 5"></path>
                            </svg>
                            Users
                        </a>
                    </nav>

                    <div class="mt-4 flex items-center justify-between gap-4 border-t border-white/10 pt-4 lg:mt-6">
                        <a href="{{ route('admin.account.edit') }}" class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ auth()->user()->name }}</p>
                            <p class="mt-0.5 text-xs text-white/50">{{ auth()->user()->is_admin ? 'Super administrator' : 'Administrator' }}</p>
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-white/65 transition hover:bg-white/8 hover:text-white">
                                Log out
                            </button>
                        </form>
                    </div>
                </aside>

                <div class="min-w-0">
                    <header class="flex min-h-16 items-center justify-between border-b border-brand-900/10 bg-white px-4 sm:px-7 lg:px-10">
                        <p class="text-sm font-medium text-ink/55">{{ auth()->user()->is_admin ? 'Administration' : 'Admin area' }}</p>
                        <a href="{{ route('home') }}" class="text-sm font-medium text-brand-700 transition hover:text-brand-950">View website</a>
                    </header>
                    <main class="px-4 py-7 sm:px-7 sm:py-9 lg:px-10 lg:py-10">
                        <div class="mx-auto max-w-7xl">
                            @yield('content')
                        </div>
                    </main>
                </div>
            </div>
        @else
            <header class="border-b border-brand-900/10 bg-white">
                <div class="shell flex min-h-18 items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="font-display text-lg font-bold text-brand-950">Hibat Apparels</a>
                    <a href="{{ route('home') }}" class="text-sm font-medium text-brand-700">Back to website</a>
                </div>
            </header>

            <main class="shell py-10 sm:py-14">
                @yield('content')
            </main>
        @endif
    </body>
</html>
