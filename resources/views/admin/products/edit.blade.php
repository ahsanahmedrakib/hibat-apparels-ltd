@extends('layouts.admin')

@section('title', 'Edit product | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('admin.products.index', ['category' => $product->product_category_id]) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 transition hover:text-brand-950">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to products
        </a>

        <div class="mt-5">
            <span class="eyebrow">Content</span>
            <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Edit product</h1>
            <p class="mt-2 text-sm text-ink/55">Update the product details, image, category or visibility.</p>
        </div>

        <section class="mt-7 rounded-3xl border border-brand-900/10 bg-white p-5 shadow-card sm:p-8">
            @include('admin.products._form', [
                'action' => route('admin.products.update', $product),
                'method' => 'PUT',
                'submitLabel' => 'Save changes',
            ])
        </section>
    </div>
@endsection
