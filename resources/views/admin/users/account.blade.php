@extends('layouts.admin')

@section('title', 'My account | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div>
            <span class="eyebrow">Account</span>
            <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">My account</h1>
            <p class="mt-2 text-sm text-ink/55">Change your own login name, email and password.</p>
        </div>

        @if (session('success'))
            <p role="status" class="mt-6 rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        <section class="mt-7 rounded-3xl border border-brand-900/10 bg-white p-5 shadow-card sm:p-8">
            @include('admin.users._form', [
                'action' => route('admin.account.update'),
                'method' => 'PUT',
                'submitLabel' => 'Save changes',
                'cancelUrl' => route('admin.social-images.index'),
                'showRole' => false,
            ])
        </section>
    </div>
@endsection
