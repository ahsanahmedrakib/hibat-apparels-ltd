@extends('layouts.admin')

@section('title', 'Admin sign in | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-md rounded-3xl border border-brand-900/10 bg-white p-6 shadow-card sm:p-9">
        <span class="eyebrow">Private access</span>
        <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950">Admin sign in</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink/55">Sign in to manage Social gallery images.</p>

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 grid gap-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-brand-950">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                    class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
                >
                @error('email')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-brand-950">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
                >
                @error('password')
                    <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                Sign in
            </button>
        </form>
    </div>
@endsection
