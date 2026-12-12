@extends('layouts.admin')

@section('title', 'Social image manager | Hibat Apparels Ltd.')

@section('content')
    <div class="grid gap-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="eyebrow">Content</span>
                <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Social images</h1>
                <p class="mt-2 text-sm text-ink/55">Photos shown in the Social gallery, grouped by category.</p>
            </div>
            <a href="{{ route('admin.social-images.create') }}" class="inline-flex w-fit items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                Upload image
            </a>
        </div>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        <section class="overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
            @if ($images->isNotEmpty())
                <div class="flex items-end justify-between gap-4 border-b border-brand-900/10 px-5 py-4">
                    <h2 class="font-display text-xl font-semibold text-brand-950">Recent uploads</h2>
                    <p class="text-xs text-ink/50">{{ $images->total() }} total</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] divide-y divide-brand-900/10 text-left">
                        <thead class="bg-brand-50/70">
                            <tr>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Image</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Category</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Uploaded</th>
                                <th scope="col" class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-ink/55">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-900/10">
                            @foreach ($images as $image)
                                <tr>
                                    <td class="px-5 py-4">
                                        <img
                                            src="{{ $image->publicUrl() }}"
                                            alt="{{ $image->category->label() }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-12 w-20 shrink-0 rounded-lg object-cover"
                                        >
                                    </td>
                                    <td class="px-5 py-4 text-sm font-medium text-brand-950">{{ $image->category->label() }}</td>
                                    <td class="px-5 py-4 text-sm text-ink/70">
                                        <time datetime="{{ $image->created_at->toAtomString() }}">
                                            {{ $image->created_at->format('M j, Y') }}
                                        </time>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.social-images.edit', $image) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                Replace
                                            </a>
                                            @can('delete-content')
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.social-images.destroy', $image) }}"
                                                    onsubmit="return confirm('Delete this image permanently?')"
                                                >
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
                    {{ $images->onEachSide(1)->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                        <svg aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <rect x="3.5" y="4" width="17" height="16" rx="2.5"></rect>
                            <circle cx="9" cy="10" r="1.5"></circle>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.5 15-5-5L6 19"></path>
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-950">No images added yet</h2>
                    <p class="mt-1 text-sm text-ink/55">Uploaded social photos will appear here.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
