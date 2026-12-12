@extends('layouts.admin')

@section('title', 'Message from '.$message->name.' | Hibat Apparels Ltd.')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('admin.contact-messages.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 transition hover:text-brand-950">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Back to messages
        </a>

        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="eyebrow">Inbox</span>
                <h1 class="mt-3 font-display text-3xl font-semibold text-brand-950 sm:text-4xl">{{ $message->subject }}</h1>
                <p class="mt-2 text-sm text-ink/55">
                    Received {{ $message->created_at_local->format('M j, Y') }} at {{ $message->created_at_local->format('g:i A') }}
                </p>
            </div>

            @can('delete-content')
                <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                        Delete message
                    </button>
                </form>
            @endcan
        </div>

        <section class="mt-7 overflow-hidden rounded-2xl border border-brand-900/10 bg-white shadow-card">
            <div class="grid gap-5 border-b border-brand-900/10 p-5 sm:grid-cols-3 sm:p-6">
                <div>
                    <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/45 uppercase">From</p>
                    <p class="mt-1.5 text-sm font-semibold text-brand-950">{{ $message->name }}</p>
                    <a href="mailto:{{ $message->email }}" class="mt-0.5 block break-all text-sm text-brand-700 underline decoration-brand-700/25 underline-offset-2 transition hover:text-brand-950">{{ $message->email }}</a>
                    @if ($message->phone)
                        <a href="tel:{{ $message->phone }}" class="mt-0.5 block text-xs text-ink/55">{{ $message->phone }}</a>
                    @endif
                </div>

                <div>
                    <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/45 uppercase">Subject</p>
                    <p class="mt-1.5 text-sm font-medium text-brand-950">{{ $message->subject }}</p>
                </div>

                <div>
                    <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/45 uppercase">Received</p>
                    <p class="mt-1.5 text-sm font-medium text-brand-950">{{ $message->created_at_local->format('M j, Y') }}</p>
                    <p class="text-xs text-ink/45">{{ $message->created_at_local->format('g:i A') }}</p>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                <p class="text-[0.6rem] font-semibold tracking-[0.18em] text-ink/45 uppercase">Message</p>
                <p class="mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-ink/70">{{ $message->message }}</p>
            </div>

            <div class="border-t border-brand-900/10 px-5 py-4 sm:px-6">
                <a href="mailto:{{ $message->email }}?subject={{ urlencode('Re: '.$message->subject) }}" class="inline-flex items-center gap-2 rounded-full bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-700">
                    <x-icon name="mail" class="h-4 w-4" />
                    Reply by email
                </a>
            </div>
        </section>
    </div>
@endsection
