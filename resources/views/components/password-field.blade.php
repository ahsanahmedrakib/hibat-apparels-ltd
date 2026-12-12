@props([
    'id' => 'password',
    'name' => 'password',
    'label' => 'Password',
    'autocomplete' => 'current-password',
    'required' => true,
    'hint' => null,
])

<div>
    <label for="{{ $id }}" class="mb-2 block text-sm font-medium text-brand-950">{{ $label }}</label>
    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="password"
            autocomplete="{{ $autocomplete }}"
            @required($required)
            class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 pr-12 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
        >
        <button
            type="button"
            data-password-toggle
            aria-controls="{{ $id }}"
            aria-pressed="false"
            aria-label="Show password"
            class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-r-xl text-ink/45 transition hover:text-brand-700 focus:outline-none focus-visible:text-brand-700"
        >
            <x-icon name="eye" data-icon-show class="h-5 w-5" />
            <x-icon name="eye-off" data-icon-hide class="hidden h-5 w-5" />
        </button>
    </div>
    @if ($hint)
        <p class="mt-2 text-xs text-ink/50">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
