@extends('layouts.app')

@section('content')
@php
    $dayNames = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
@endphp

<div class="space-y-8">
    <section class="section-card p-6 sm:p-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="pill-label">Habits</p>
                <h1 class="mt-3 text-3xl font-extrabold text-slate-900">All your routines</h1>
                <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">Semua habit kamu tampil di sini. Yang memang jatuh hari ini tetap muncul paling atas supaya mudah dicek.</p>
            </div>
            <a href="{{ route('habits.create') }}" class="btn-primary">
                New habit
            </a>
        </div>
    </section>

    @if (session('success'))
        <div class="rounded-[1.5rem] border border-[#cfe1d7] bg-[#edf6f0] px-5 py-4 text-sm font-semibold text-[#295d4f]">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid gap-5 xl:grid-cols-2">
        @forelse ($habits as $habit)
            <article class="section-card p-6 transition hover:-translate-y-0.5 hover:shadow-[0_20px_55px_-32px_rgba(15,23,42,0.38)]">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="mt-1 flex h-14 w-14 items-center justify-center rounded-[1.3rem] text-base font-extrabold text-white shadow-lg" style="background-color: {{ $habit->color }}">
                            {{ strtoupper(substr($habit->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <h2 class="truncate text-xl font-extrabold text-slate-900">{{ $habit->name }}</h2>
                            <p class="mt-2 text-sm leading-7 text-slate-500">{{ $habit->description ?: 'No description yet. Keep it clear and easy to repeat.' }}</p>
                        </div>
                    </div>

                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $habit->today_done > 0 ? 'bg-[#e1f0e7] text-[#295d4f]' : ($habit->frequency === 'daily' || in_array(now()->dayOfWeekIso, $habit->days_of_week ?? []) ? 'bg-[#f5e6dc] text-[#9c5b40]' : 'bg-[#ece8df] text-slate-600') }}">
                        {{ $habit->today_done > 0 ? 'Logged today' : ($habit->frequency === 'daily' || in_array(now()->dayOfWeekIso, $habit->days_of_week ?? []) ? 'Due today' : 'Upcoming') }}
                    </span>
                </div>

                <div class="mt-5 flex flex-wrap gap-2 text-sm text-slate-600">
                    <span class="rounded-full bg-[#f2efe8] px-3 py-1.5">{{ ucfirst($habit->frequency) }}</span>
                    <span class="rounded-full bg-[#f2efe8] px-3 py-1.5">Target {{ $habit->target_streak }} days</span>
                    <span class="rounded-full bg-[#f2efe8] px-3 py-1.5">Current {{ $habit->current_streak }} days</span>
                    @if (!empty($habit->days_of_week))
                        <span class="rounded-full bg-[#f2efe8] px-3 py-1.5">
                            {{ collect($habit->days_of_week)->map(fn ($day) => $dayNames[$day] ?? $day)->implode(', ') }}
                        </span>
                    @endif
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button type="button" onclick="quickLog({{ $habit->id }}, 'completed')" class="inline-flex items-center justify-center rounded-[1rem] bg-[#295d4f] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#21493d]">
                            Mark done
                        </button>
                        <button type="button" onclick="quickLog({{ $habit->id }}, 'missed')" class="inline-flex items-center justify-center rounded-[1rem] bg-[#b86f52] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#a56146]">
                            Mark missed
                        </button>
                    </div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('habits.edit', $habit) }}" class="text-sm font-semibold text-slate-600 transition hover:text-slate-900">Edit</a>
                        <a href="{{ route('habits.show', $habit) }}" class="text-sm font-semibold text-[#295d4f] transition hover:text-[#1f3f37]">View details</a>
                        <form method="POST" action="{{ route('habits.destroy', $habit) }}" onsubmit="return confirm('Delete this habit? This will also remove its history.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-semibold text-[#b86f52] transition hover:text-[#9f583e]">Delete</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="section-muted p-10 text-center xl:col-span-2">
                <p class="pill-label">No habits yet</p>
                <h2 class="mt-3 text-2xl font-extrabold text-slate-900">You haven't added any habits</h2>
                <p class="mt-2 text-sm leading-7 text-slate-500">Create your first habit and it will appear here immediately.</p>
                <a href="{{ route('habits.create') }}" class="btn-primary mt-5">
                    Create your first habit
                </a>
            </div>
        @endforelse
    </section>
</div>

<script>
    function quickLog(habitId, status) {
        fetch(`/habits/${habitId}/log`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                date: new Date().toISOString().split('T')[0],
                status: status
            })
        }).then(() => window.location.reload());
    }
</script>
@endsection
