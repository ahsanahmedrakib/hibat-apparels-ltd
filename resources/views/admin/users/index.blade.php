@extends('layouts.admin')

@section('title', 'Users | Hibat Apparels Ltd.')

@section('content')
    <div class="grid gap-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="eyebrow">People</span>
                <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Users</h1>
                <p class="mt-2 text-sm text-ink/55">
                    {{ auth()->user()->is_admin ? 'Manage super admins and admins.' : 'Your account details.' }}
                </p>
            </div>
            @can('manage-users')
                <a href="{{ route('admin.users.create') }}" class="inline-flex w-fit items-center justify-center rounded-full bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700">
                    Add user
                </a>
            @endcan
        </div>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </p>
        @endif

        <section class="overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] divide-y divide-brand-900/10 text-left">
                    <thead class="bg-brand-50/70">
                        <tr>
                            <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">User</th>
                            <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Role</th>
                            <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Joined</th>
                            <th scope="col" class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-ink/55">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-900/10">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-semibold text-brand-700">
                                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-brand-950">
                                                {{ $user->name }}
                                                @if ($user->is(auth()->user()))
                                                    <span class="ml-1 text-xs font-normal text-ink/45">(you)</span>
                                                @endif
                                            </p>
                                            <p class="truncate text-xs text-ink/50">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($user->is_admin)
                                        <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-brand-700">Super admin</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-sand px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-ink/60">Admin</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm text-ink/70">{{ $user->created_at->format('M j, Y') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if (auth()->user()->is_admin)
                                            <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                Edit
                                            </a>
                                        @elseif ($user->is(auth()->user()))
                                            <a href="{{ route('admin.account.edit') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                Edit
                                            </a>
                                        @endif
                                        @if (auth()->user()->is_admin && ! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user permanently?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-brand-900/10 px-5 py-4">
                {{ $users->onEachSide(1)->links() }}
            </div>
        </section>
    </div>
@endsection
