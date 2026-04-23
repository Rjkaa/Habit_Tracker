@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="section-card p-6 sm:p-7">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
            <div>
                <p class="pill-label">Journal</p>
                <h1 class="mt-3 text-3xl font-extrabold text-slate-900">Leave a clear note for today</h1>
                <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">Capture how the day felt, what helped, and what you want to remember when tomorrow starts.</p>
            </div>
            <div class="section-muted p-5">
                <p class="text-sm font-semibold text-slate-700">Today's prompt</p>
                <p class="mt-2 text-sm leading-7 text-slate-600">What made it easier to stay consistent today, and what would you like to repeat tomorrow?</p>
            </div>
        </div>
    </section>

    @if (session('success'))
        <div class="rounded-[1.5rem] border border-[#cfe1d7] bg-[#edf6f0] px-5 py-4 text-sm font-semibold text-[#295d4f]">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="section-card p-6 sm:p-7">
            <p class="pill-label">Write entry</p>
            <h2 class="mt-3 text-2xl font-extrabold text-slate-900">Today's reflection</h2>
            <form method="POST" action="{{ route('journals.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="date" class="mb-2 block text-sm font-semibold text-slate-700">Date</label>
                    <input id="date" type="date" name="date" value="{{ old('date', now()->toDateString()) }}" required class="field-input">
                    @error('date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="mb-2 block text-sm font-semibold text-slate-700">What happened today?</label>
                    <textarea id="content" name="content" rows="11" required class="field-input min-h-[260px]" placeholder="Write a short reflection about your routines, mood, wins, or friction points.">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">
                    Save journal
                </button>
            </form>
        </div>

        <div class="section-card p-6 sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="pill-label">Recent entries</p>
                    <h2 class="mt-3 text-2xl font-extrabold text-slate-900">Your recent notes</h2>
                </div>
                <span class="rounded-full bg-[#f2efe8] px-3 py-1.5 text-sm font-semibold text-slate-600">{{ $journals->total() }} entries</span>
            </div>

            <div class="mt-6 space-y-4">
                @forelse ($journals as $journal)
                    <article class="rounded-[1.5rem] border border-[#e3e5df] bg-[#fcfbf8] p-5">
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-sm font-bold text-slate-900">{{ $journal->date->format('d M Y') }}</p>
                            @if ($journal->date->isToday())
                                <span class="rounded-full bg-[#e1f0e7] px-3 py-1 text-xs font-bold text-[#295d4f]">Today</span>
                            @endif
                        </div>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $journal->content }}</p>
                    </article>
                @empty
                    <div class="section-muted p-8 text-center">
                        <p class="pill-label">No entries yet</p>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">Your journal is empty</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-500">Write a first entry to start noticing patterns behind your habits.</p>
                    </div>
                @endforelse
            </div>

            @if ($journals->hasPages())
                <div class="mt-6">
                    {{ $journals->links() }}
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
