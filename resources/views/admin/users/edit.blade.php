@extends('layouts.admin')

@section('title', 'Edit user | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 transition hover:text-brand-950">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to users
        </a>

        <div class="mt-5">
            <span class="eyebrow">People</span>
            <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Edit user</h1>
            <p class="mt-2 text-sm text-ink/55">Update {{ $user->name }}'s login details or password.</p>
        </div>

        <section class="mt-7 rounded-3xl border border-brand-900/10 bg-white p-5 shadow-card sm:p-8">
            @include('admin.users._form', [
                'action' => route('admin.users.update', $user),
                'method' => 'PUT',
                'submitLabel' => 'Save changes',
                'cancelUrl' => route('admin.users.index'),
                'showRole' => false,
            ])
        </section>
    </div>
@endsection
