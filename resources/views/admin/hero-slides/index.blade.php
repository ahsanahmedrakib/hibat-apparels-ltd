@extends('layouts.admin')

@section('title', 'Hero slides | Hibat Apparels Ltd.')

@section('content')
    <div class="grid gap-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="eyebrow">Content</span>
                <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Hero slides</h1>
                <p class="mt-2 text-sm text-ink/55">Manage the slides shown in the homepage hero carousel.</p>
            </div>
            <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex w-fit items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                Add slide
            </a>
        </div>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        <section class="overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
            @if ($slides->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] divide-y divide-brand-900/10 text-left">
                        <thead class="bg-brand-50/70">
                            <tr>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Slide</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Eyebrow</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Order</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Status</th>
                                <th scope="col" class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-ink/55">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-900/10">
                            @foreach ($slides as $slide)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <img
                                                src="{{ asset($slide->image) }}"
                                                alt=""
                                                loading="lazy"
                                                decoding="async"
                                                class="h-12 w-20 shrink-0 rounded-lg object-cover"
                                            >
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-brand-950">{{ $slide->titleLines()[0] ?? $slide->title }}</p>
                                                <p class="mt-0.5 text-xs text-ink/50">Added {{ $slide->created_at->format('M j, Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-ink/70">{{ $slide->eyebrow }}</td>
                                    <td class="px-5 py-4 text-sm text-ink/70">{{ $slide->sort_order }}</td>
                                    <td class="px-5 py-4">
                                        @if ($slide->is_active)
                                            <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-brand-700">Active</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-red-700">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                Edit
                                            </a>
                                            @can('delete-content')
                                                <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Delete this hero slide permanently?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-brand-900/10 px-5 py-4">
                    {{ $slides->onEachSide(1)->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                        <svg aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="2.5"></rect>
                            <path d="M3 15h18"></path>
                            <circle cx="8" cy="9.5" r="1.3"></circle>
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-950">No hero slides yet</h2>
                    <p class="mt-1 text-sm text-ink/55">The homepage falls back to the bundled defaults until you add one.</p>
                    <a href="{{ route('admin.hero-slides.create') }}" class="mt-5 inline-flex items-center justify-center rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                        Add your first slide
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection
