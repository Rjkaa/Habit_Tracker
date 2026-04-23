<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Habit Tracker') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-slate-900">
    @php
        $user = Auth::user();
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'dashboard'],
            ['label' => 'Habits', 'route' => 'habits.index'],
            ['label' => 'Journal', 'route' => 'journals.index'],
        ];
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[280px_1fr]">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-[#d9ded7] bg-[#f3eee4]/95 text-slate-800 shadow-2xl shadow-slate-900/10 backdrop-blur-xl transition-transform duration-300 lg:static lg:w-auto lg:translate-x-0">
            <div class="flex h-full flex-col">
                <div class="border-b border-[#d9ded7] px-6 py-7">
                    <a href="{{ route('dashboard') }}" class="block">
                        <p class="text-xs font-extrabold uppercase tracking-[0.32em] text-[#295d4f]">HabitTrack</p>
                        <h1 class="mt-3 text-2xl font-extrabold text-slate-900">Quiet progress, every day</h1>
                        <p class="mt-2 text-sm leading-6 text-slate-600">A calmer space to track routines and reflect without the clutter.</p>
                    </a>
                </div>

                <nav class="flex-1 space-y-2 px-4 py-6">
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center rounded-[1.2rem] px-4 py-3 text-sm font-semibold transition {{ request()->routeIs($item['route']) ? 'bg-[#1f3f37] text-white shadow-lg shadow-[#295d4f]/20' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-[#d9ded7] p-4">
                    <div class="section-card p-4">
                        <p class="text-xs font-extrabold uppercase tracking-[0.24em] text-[#295d4f]">Signed in as</p>
                        <p class="mt-3 truncate font-bold text-slate-900">{{ $user?->name }}</p>
                        <p class="truncate text-sm text-slate-500">{{ $user?->email }}</p>
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button type="submit" class="w-full rounded-[1rem] bg-[#b86f52] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#a35f45]">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="min-w-0">
            <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-950/30 backdrop-blur-sm lg:hidden"></div>

            <header class="sticky top-0 z-20 border-b border-white/60 bg-[#f8f5ee]/85 backdrop-blur-xl">
                <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button id="sidebar-toggle" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-[#d6ddd5] bg-white/90 text-slate-700 lg:hidden">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.28em] text-[#295d4f]">Daily progress</p>
                            <p class="text-sm text-slate-600">{{ now()->format('l, d M Y') }}</p>
                        </div>
                    </div>

                    <div class="hidden items-center gap-3 sm:flex">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#1f3f37] text-sm font-bold text-white shadow-lg shadow-[#295d4f]/15">
                            {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-slate-900">{{ $user?->name }}</p>
                            <p class="text-xs text-slate-500">Small actions compound quietly</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        const openSidebar = () => {
            sidebar?.classList.remove('-translate-x-full');
            sidebarOverlay?.classList.remove('hidden');
        };

        const closeSidebar = () => {
            sidebar?.classList.add('-translate-x-full');
            sidebarOverlay?.classList.add('hidden');
        };

        sidebarToggle?.addEventListener('click', openSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);
    </script>
</body>
</html>
