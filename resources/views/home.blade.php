@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="relative overflow-hidden rounded-[2.25rem] bg-[#1f3f37] px-6 py-8 text-white shadow-[0_28px_80px_-36px_rgba(31,63,55,0.7)] sm:px-8 sm:py-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.16),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(184,111,82,0.28),_transparent_28%)]"></div>
        <div class="relative grid gap-8 lg:grid-cols-[1.4fr_0.9fr] lg:items-end">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.34em] text-[#dce9e0]">Dashboard</p>
                <h1 class="mt-4 max-w-2xl text-3xl font-extrabold leading-tight sm:text-5xl">Welcome back, {{ $user->name }}.</h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-[#d7e3dd] sm:text-base">
                    Review today's progress, keep your routines moving, and leave a short note about how the day actually felt.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('habits.create') }}" class="btn-soft">
                        Create habit
                    </a>
                    <a href="{{ route('journals.index') }}" class="inline-flex items-center justify-center rounded-[1.1rem] border border-white/20 px-5 py-3 font-semibold text-white transition hover:bg-white/10">
                        Open journal
                    </a>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                <div class="rounded-[1.6rem] border border-white/10 bg-white/10 p-5 backdrop-blur-md">
                    <p class="text-sm text-[#d7e3dd]">Total habits</p>
                    <p class="mt-3 text-4xl font-extrabold">{{ $totalHabits }}</p>
                </div>
                <div class="rounded-[1.6rem] border border-white/10 bg-white/10 p-5 backdrop-blur-md">
                    <p class="text-sm text-[#d7e3dd]">Completed today</p>
                    <p class="mt-3 text-4xl font-extrabold">{{ $todayWins }}</p>
                </div>
                <div class="rounded-[1.6rem] border border-white/10 bg-white/10 p-5 backdrop-blur-md">
                    <p class="text-sm text-[#d7e3dd]">Best streak</p>
                    <p class="mt-3 text-4xl font-extrabold">{{ $streakData->max() ?? 0 }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-8 lg:grid-cols-[1.45fr_0.95fr]">
        <div class="section-card p-6 sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="pill-label">Recent habits</p>
                    <h2 class="mt-3 text-2xl font-extrabold text-slate-900">What you're keeping in motion</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-500">A quick look at the habits you've added most recently.</p>
                </div>
                <a href="{{ route('habits.index') }}" class="hidden text-sm font-semibold text-[#295d4f] transition hover:text-[#1f3f37] sm:inline">View all</a>
            </div>

            <div class="mt-6 space-y-4">
                @forelse ($user->habits as $habit)
                    <article class="rounded-[1.7rem] border border-[#e3e5df] bg-[#fcfbf8] p-5 transition hover:-translate-y-0.5 hover:shadow-[0_16px_45px_-28px_rgba(15,23,42,0.35)]">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-4">
                                <div class="mt-1 flex h-14 w-14 items-center justify-center rounded-[1.3rem] text-sm font-extrabold text-white shadow-lg" style="background-color: {{ $habit->color }}">
                                    {{ strtoupper(substr($habit->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-lg font-extrabold text-slate-900">{{ $habit->name }}</h3>
                                    <p class="mt-1 text-sm leading-7 text-slate-500">{{ $habit->description ?: 'A simple routine with room to grow.' }}</p>
                                </div>
                            </div>

                            <a href="{{ route('habits.show', $habit) }}" class="btn-secondary text-sm">
                                Details
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="section-muted p-8 text-center">
                        <p class="pill-label">Start here</p>
                        <h3 class="mt-3 text-xl font-extrabold text-slate-900">No habits yet</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-500">Create your first routine and your dashboard will begin to feel alive.</p>
                        <a href="{{ route('habits.create') }}" class="btn-primary mt-5">
                            Create your first habit
                        </a>
                    </div>
                @endforelse
            </div>
        </div>


            <section class="section-muted p-6">
                <p class="pill-label">Today's note</p>
                <h2 class="mt-3 text-2xl font-extrabold text-slate-900">Stay honest with your streaks</h2>
                @if ($hasUnloggedTodayHabits)
                    <p class="mt-3 text-sm leading-7 text-slate-600">You still have habits waiting to be logged today. A short check-in now keeps your progress believable.</p>
                    <a href="{{ route('habits.index') }}" class="btn-primary mt-5">Go to habits</a>
                @else
                    <p class="mt-3 text-sm leading-7 text-slate-600">Everything due today has already been logged. This is a good moment to add a short journal reflection.</p>
                    <a href="{{ route('journals.index') }}" class="btn-primary mt-5">Open journal</a>
                @endif
            </section>
        </div>
    </section>
</div>
@endsection
