@extends('layouts.guest')

@section('content')
<div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] shell-surface lg:grid-cols-[1.05fr_0.95fr]">
    <section class="relative hidden min-h-full overflow-hidden bg-[#1f3f37] px-8 py-10 text-white lg:block">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.16),_transparent_34%),radial-gradient(circle_at_bottom_right,_rgba(184,111,82,0.22),_transparent_28%)]"></div>
        <div class="relative flex h-full flex-col justify-between">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.34em] text-[#dce9e0]">HabitTrack</p>
                <h1 class="mt-6 max-w-sm text-4xl font-extrabold leading-tight">Build a steadier day with fewer distractions.</h1>
                <p class="mt-5 max-w-md text-sm leading-7 text-[#d7e3dd]">
                    Track routines, notice your patterns, and keep a simple journal in one calm workspace.
                </p>
            </div>

            <div class="space-y-4">
                <div class="rounded-[1.6rem] border border-white/15 bg-white/10 p-5 backdrop-blur-md">
                    <p class="text-sm leading-7 text-[#ebf1ed]">"Consistency feels easier when the interface stays out of the way."</p>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-[1.4rem] bg-white/10 p-4">
                        <p class="text-2xl font-extrabold">Daily</p>
                        <p class="mt-1 text-[#d7e3dd]">check-ins</p>
                    </div>
                    <div class="rounded-[1.4rem] bg-white/10 p-4">
                        <p class="text-2xl font-extrabold">Simple</p>
                        <p class="mt-1 text-[#d7e3dd]">reflection</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-6 py-8 sm:px-8 sm:py-10">
        <div class="mx-auto max-w-md">
            <div class="mb-8">
                <p class="pill-label">Welcome back</p>
                <h2 class="mt-3 text-3xl font-extrabold text-slate-900">Sign in to continue</h2>
                <p class="mt-3 text-sm leading-7 text-slate-500">Open your dashboard, update today's habits, and keep your progress moving.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field-input @error('email') border-red-400 focus:ring-red-100 @enderror" placeholder="you@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input id="password" type="password" name="password" required class="field-input @error('password') border-red-400 focus:ring-red-100 @enderror" placeholder="Enter your password">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                    <label class="inline-flex items-center gap-3">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#295d4f] focus:ring-[#295d4f]">
                        <span>Remember me</span>
                    </label>

                    <a href="{{ route('register') }}" class="font-semibold text-[#295d4f] transition hover:text-[#1f3f37]">Create account</a>
                </div>

                <button type="submit" class="btn-primary w-full">
                    Log in
                </button>
            </form>
        </div>
    </section>
</div>
@endsection
