@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <section class="relative overflow-hidden rounded-[2.25rem] bg-[#1f3f37] px-6 py-8 text-white shadow-[0_28px_80px_-36px_rgba(31,63,55,0.7)] sm:px-8 sm:py-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.16),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(184,111,82,0.28),_transparent_28%)]"></div>
        <div class="relative grid gap-8 lg:grid-cols-[1.4fr_0.9fr] lg:items-end">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.34em] text-[#dce9e0]">Dashboard</p>
                <h1 class="mt-4 max-w-2xl text-3xl font-extrabold leading-tight sm:text-5xl">Welcome back, {{ $user->name }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-[#d7e3dd] sm:text-base">
                    Review today's progress, keep your routines moving, and leave a short note about how the day actually felt.
                </p>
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
</div>
@endsection
