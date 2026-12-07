@extends('layouts.app')

@section('title', $category->label().' | Social Activity | Hibat Apparels Ltd.')

@section('content')
    <section class="section">
        <div class="shell">
            <div class="mb-8">
                <a href="{{ route('social.index') }}" class="text-sm font-medium text-brand-600 transition hover:text-brand-800">
                    Social Activity
                </a>
                <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl">
                    {{ $category->label() }}
                </h1>
            </div>

            @if ($images->isNotEmpty())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                    @foreach ($images as $image)
                        <figure class="overflow-hidden rounded-2xl bg-white shadow-card">
                            <button
                                type="button"
                                class="block w-full"
                                data-social-lightbox-trigger
                                data-social-lightbox-group="category-{{ $category->value }}"
                                aria-label="Preview {{ $category->label() }} image {{ $images->firstItem() + $loop->index }}"
                            >
                                <img
                                    src="{{ $image->publicUrl() }}"
                                    alt="{{ $category->label() }} gallery image {{ $images->firstItem() + $loop->index }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-square w-full object-cover"
                                >
                            </button>
                        </figure>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $images->onEachSide(1)->links() }}
                </div>
            @else
                <p class="rounded-2xl border border-brand-900/10 bg-white px-5 py-8 text-center text-sm text-ink/60">
                    No images have been added to this category yet.
                </p>
            @endif
        </div>
    </section>

    @include('social.lightbox')
@endsection
