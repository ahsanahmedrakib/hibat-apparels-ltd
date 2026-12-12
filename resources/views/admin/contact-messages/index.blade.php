@extends('layouts.admin')

@section('title', 'Contact messages | Hibat Apparels Ltd.')

@section('content')
    <div class="grid gap-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="eyebrow">Inbox</span>
                <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">Contact messages</h1>
                <p class="mt-2 text-sm text-ink/55">Review enquiries submitted through the website.</p>
            </div>
            <p class="w-fit rounded-full border border-brand-900/10 bg-white px-4 py-2 text-sm font-medium text-ink/65">
                {{ $messages->total() }} {{ $messages->total() === 1 ? 'message' : 'messages' }}
            </p>
        </div>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-brand-600/20 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </p>
        @endif

        <section class="overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
            @if ($messages->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="min-w-[980px] w-full divide-y divide-brand-900/10 text-left">
                        <thead class="bg-brand-50/70">
                            <tr>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Received</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">From</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Subject</th>
                                <th scope="col" class="px-5 py-4 text-xs font-semibold uppercase tracking-wide text-ink/55">Message</th>
                                <th scope="col" class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wide text-ink/55">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-900/10">
                            @foreach ($messages as $message)
                                <tr class="align-top">
                                    <td class="whitespace-nowrap px-5 py-5">
                                        <time class="text-sm font-medium text-brand-950" datetime="{{ $message->created_at_local->toAtomString() }}">
                                            {{ $message->created_at_local->format('M j, Y') }}
                                        </time>
                                        <p class="mt-1 text-xs text-ink/45">{{ $message->created_at_local->format('g:i A') }}</p>
                                    </td>
                                    <td class="px-5 py-5">
                                        <p class="whitespace-nowrap text-sm font-semibold text-brand-950">{{ $message->name }}</p>
                                        <a href="mailto:{{ $message->email }}" class="mt-1 block text-sm text-brand-700 underline decoration-brand-700/25 underline-offset-2 hover:text-brand-950">
                                            {{ $message->email }}
                                        </a>
                                        @if ($message->phone)
                                            <a href="tel:{{ $message->phone }}" class="mt-1 block text-xs text-ink/55">{{ $message->phone }}</a>
                                        @endif
                                    </td>
                                    <td class="px-5 py-5 text-sm font-medium text-brand-950">{{ $message->subject }}</td>
                                    <td class="max-w-xl px-5 py-5 text-sm leading-relaxed text-ink/70">
                                        <p class="whitespace-pre-line break-words">{{ $message->message }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-5">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="rounded-lg px-3 py-2 text-sm font-medium text-brand-700 transition hover:bg-brand-50">
                                                View
                                            </a>
                                            @can('delete-content')
                                                <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?')">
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
                    {{ $messages->onEachSide(1)->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-700">
                        <svg aria-hidden="true" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="5" width="18" height="14" rx="2.5"></rect>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"></path>
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-950">Your inbox is clear</h2>
                    <p class="mt-1 text-sm text-ink/55">New website enquiries will appear here.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
