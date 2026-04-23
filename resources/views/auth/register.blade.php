@extends('layouts.guest')

@section('content')
<div class="grid w-full max-w-5xl overflow-hidden rounded-[2rem] shell-surface lg:grid-cols-[0.98fr_1.02fr]">
    <section class="px-6 py-8 sm:px-8 sm:py-10">
        <div class="mx-auto max-w-md">
            <div class="mb-8">
                <p class="pill-label">Create account</p>
                <h2 class="mt-3 text-3xl font-extrabold text-slate-900">Start your quieter routine</h2>
                <p class="mt-3 text-sm leading-7 text-slate-500">Set up your space once, then keep habits and reflections in one consistent flow.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus class="field-input @error('name') border-red-400 focus:ring-red-100 @enderror" placeholder="Your name">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="field-input @error('email') border-red-400 focus:ring-red-100 @enderror" placeholder="you@example.com">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="field-input @error('password') border-red-400 focus:ring-red-100 @enderror" placeholder="Create a strong password">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password-confirm" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" class="field-input" placeholder="Repeat your password">
                </div>

                <div class="flex flex-col gap-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                    <span>Already have an account?</span>
                    <a href="{{ route('login') }}" class="font-semibold text-[#295d4f] transition hover:text-[#1f3f37]">Sign in</a>
                </div>

                <button type="submit" class="btn-primary w-full">
                    Register
                </button>
            </form>
        </div>
    </section>

    <section class="relative hidden min-h-full overflow-hidden bg-[#efe4d8] px-8 py-10 lg:block">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(41,93,79,0.16),_transparent_32%),radial-gradient(circle_at_bottom_left,_rgba(184,111,82,0.20),_transparent_30%)]"></div>
        <div class="relative flex h-full flex-col justify-between">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.34em] text-[#295d4f]">A steady start</p>
                <h1 class="mt-6 max-w-sm text-4xl font-extrabold leading-tight text-slate-900">Design a habit system that feels human.</h1>
                <p class="mt-5 max-w-md text-sm leading-7 text-slate-600">
                    No loud gradients, no dashboard overload. Just enough structure to help you show up again tomorrow.
                </p>
            </div>

            <div class="grid gap-4">
                <div class="rounded-[1.5rem] bg-white/75 p-5 shadow-[0_18px_40px_-24px_rgba(15,23,42,0.28)]">
                    <p class="text-sm font-semibold text-slate-900">Track</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">See what is due today without hunting through clutter.</p>
                </div>
                <div class="rounded-[1.5rem] bg-white/75 p-5 shadow-[0_18px_40px_-24px_rgba(15,23,42,0.28)]">
                    <p class="text-sm font-semibold text-slate-900">Reflect</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Capture what worked, what slipped, and what to try next.</p>
                </div>
                <div class="rounded-[1.5rem] bg-[#1f3f37] p-5 text-white shadow-[0_18px_40px_-24px_rgba(15,23,42,0.38)]">
                    <p class="text-sm font-semibold">Repeat</p>
                    <p class="mt-2 text-sm leading-7 text-[#d7e3dd]">Consistency grows better in a space that feels calm and intentional.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
