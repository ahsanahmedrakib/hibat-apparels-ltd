@php
    $user ??= null;
    $editing = $user !== null;
    $showRole = $showRole ?? false;
@endphp

<form method="POST" action="{{ $action }}" class="grid gap-5">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-brand-950">Login name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user?->name) }}"
                required
                maxlength="255"
                autocomplete="name"
                class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
            >
            @error('name')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-brand-950">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user?->email) }}"
                required
                maxlength="255"
                autocomplete="email"
                class="w-full rounded-xl border border-brand-900/15 bg-cream px-4 py-3 text-sm text-brand-950 outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15"
            >
            @error('email')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <x-password-field
            id="password"
            name="password"
            :label="$editing ? 'New password' : 'Password'"
            autocomplete="new-password"
            :required="! $editing"
            :hint="$editing ? 'Leave empty to keep the current password. Minimum 8 characters.' : 'Minimum 8 characters.'"
        />

        <x-password-field
            id="password_confirmation"
            name="password_confirmation"
            label="Confirm password"
            autocomplete="new-password"
            :required="! $editing"
        />
    </div>

    @if ($showRole)
        <div class="rounded-xl border border-brand-900/10 bg-cream/60 p-4">
            <label for="is_admin" class="inline-flex items-center gap-2 text-sm font-medium text-brand-950">
                <input type="hidden" name="is_admin" value="0">
                <input
                    id="is_admin"
                    name="is_admin"
                    type="checkbox"
                    value="1"
                    @checked(old('is_admin', $user?->is_admin ?? false))
                    class="size-4 rounded border-brand-900/20 text-brand-600 focus:ring-brand-600/30"
                >
                Super admin access
            </label>
            <p class="mt-1.5 text-xs text-ink/50">Super admins can delete content and manage other user accounts. Leave unchecked to create a regular admin.</p>
            @error('is_admin')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div class="flex items-center justify-end gap-3 border-t border-brand-900/10 pt-5">
        <a href="{{ $cancelUrl }}" class="rounded-full px-5 py-2.5 text-sm font-semibold text-ink/60 transition hover:bg-brand-50 hover:text-brand-950">
            Cancel
        </a>
        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
            {{ $submitLabel }}
        </button>
    </div>
</form>
