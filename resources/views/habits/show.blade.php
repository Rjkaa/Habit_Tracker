@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    @php
        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $statusLabels = [
            'completed' => 'Selesai',
            'missed' => 'Terlewat',
        ];
    @endphp

    @if (session('success'))
        <div class="rounded-[1.5rem] border border-[#1f3f37] bg-[#edf6f0] px-5 py-4 text-sm font-semibold text-[#295d4f]">
            {{ session('success') }}
        </div>
    @endif

    <section class="relative overflow-hidden rounded-[2.1rem] bg-[#1f3f37] px-5 py-6 text-white shadow-[0_28px_80px_-36px_rgba(31,63,55,0.7)] sm:px-6 sm:py-7">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.14),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(255,255,255,0.08),_transparent_26%)]"></div>
        <div class="relative grid gap-4 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.32em] text-[#dce9e0]">Detail Kebiasaan</p>
                <div class="mt-4 flex items-start gap-3">
                    <div class="flex h-14 w-14 items-center justify-center rounded-[1.1rem] text-base font-extrabold text-white shadow-lg" style="background-color: {{ $habit->color }}">
                        {{ strtoupper(substr($habit->name, 0, 2)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-extrabold text-white">{{ $habit->name }}</h1>
                        <p class="mt-2 max-w-xl text-sm leading-7 text-[#d7e3dd]">{{ $habit->description ?: 'Belum ada deskripsi untuk habit ini.' }}</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-[1.25rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-md">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#d7e3dd]">Rangkaian Saat Ini</p>
                    <p class="mt-2 text-2xl font-extrabold text-white">{{ $streak }}</p>
                </div>
                <div class="rounded-[1.25rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-md">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#d7e3dd]">Target Kebiasaan</p>
                    <p class="mt-2 text-2xl font-extrabold text-white">{{ $habit->target_streak }} hari</p>
                </div>
                <div class="rounded-[1.25rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-md">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#d7e3dd]">Status Hari Ini</p>
                    <p class="mt-2 text-lg font-extrabold text-white">{{ $todayEntry?->status ? ($statusLabels[$todayEntry->status] ?? ucfirst($todayEntry->status)) : 'Belum dicatat' }}</p>
                </div>
                <div class="rounded-[1.25rem] border border-white/10 bg-white/10 px-4 py-4 backdrop-blur-md">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#d7e3dd]">Jadwal</p>
                    <p class="mt-2 text-lg font-extrabold leading-tight text-white">
                        @if ($habit->frequency === 'daily')
                            Setiap hari
                        @elseif (!empty($habit->days_of_week))
                            {{ collect($habit->days_of_week)->map(fn ($day) => $dayNames[$day] ?? $day)->implode(', ') }}
                        @else
                            Jadwal mingguan belum diatur
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-[2rem] border border-[#dbe7e1] bg-white p-5 shadow-[0_20px_50px_-35px_rgba(31,63,55,0.35)] sm:p-6">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <p class="pill-label">Perkembangan Kebiasaan</p>
                <h2 class="mt-3 text-xl font-extrabold text-slate-900">Ringkasan 21 Hari Terakhir</h2>
                <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">Grafik dibuat lebih ringkas supaya cepat dibaca, tapi status harian tetap jelas.</p>
            </div>
            <a href="{{ route('habits.index') }}" class="text-sm font-semibold text-[#295d4f] transition hover:text-[#1f3f37]">Kembali ke daftar kebiasaan</a>
        </div>

        <div class="mt-6 grid gap-5 xl:grid-cols-[1fr_0.85fr]">
            <div class="rounded-[1.5rem] border border-[#dbe7e1] bg-[#f6fbf8] p-4 sm:p-5">
                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-600">
                    <span class="rounded-full border border-[#cae4d7] bg-[#eaf5ef] px-3 py-1.5 font-semibold text-[#295d4f]">{{ $chartData['summary']['completion_rate'] }}% selesai</span>
                    <span>{{ $chartData['summary']['completed'] }} dari {{ $chartData['summary']['scheduled'] }} hari terjadwal berhasil diselesaikan.</span>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <div class="flex min-w-[520px] items-end gap-2">
                        @foreach ($chartData['items'] as $item)
                            @php
                                $barColor = match (true) {
                                    $item['status'] === 'completed' => 'bg-[#295d4f]',
                                    $item['status'] === 'missed' => 'bg-[#6f9285]',
                                    $item['is_scheduled'] => 'bg-slate-300',
                                    default => 'bg-[#dce7e1]',
                                };

                                $barHeight = match (true) {
                                    $item['status'] === 'completed' => 'h-12',
                                    $item['status'] === 'missed' => 'h-8',
                                    $item['is_scheduled'] => 'h-6',
                                    default => 'h-4',
                                };
                            @endphp

                            <div class="flex min-w-0 flex-1 flex-col items-center gap-2">
                                <div title="{{ $item['full_label'] }}" class="w-full rounded-full {{ $barColor }} {{ $barHeight }}"></div>
                                <span class="text-[10px] font-semibold text-slate-400">{{ \Illuminate\Support\Str::before($item['short_label'], ' ') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-3 text-xs text-slate-600">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#295d4f]"></span>
                        <span>Selesai</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#6f9285]"></span>
                        <span>Terlewat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        <span>Belum diisi</span>
                    </div>
                </div>
            </div>

            <div class="rounded-[1.5rem] border border-[#dbe7e1] bg-[#f8fcfa] p-5 sm:p-6">
                <div>
                    <p class="pill-label">Riwayat Terbaru</p>
                    <h2 class="mt-3 text-2xl font-extrabold text-slate-900">Catatan Aktivitas</h2>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($entries as $entry)
                        <article class="rounded-[1.2rem] border border-[#e2ede7] bg-white p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($entry->date)->locale('id')->translatedFormat('d M Y') }}</p>
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $entry->status === 'completed' ? 'bg-[#e1f0e7] text-[#295d4f]' : 'bg-[#eef6f2] text-[#44685b]' }}">
                                    {{ $statusLabels[$entry->status] ?? ucfirst($entry->status) }}
                                </span>
                            </div>
                            @if ($entry->notes)
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $entry->notes }}</p>
                            @endif
                        </article>
                    @empty
                        <div class="section-muted p-8 text-center">
                            <p class="pill-label">Belum Ada Catatan</p>
                            <h3 class="mt-3 text-xl font-extrabold text-slate-900">Kebiasaan ini belum punya riwayat</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-500">Mulai catat perkembangan kebiasaan supaya progresmu bisa terlihat dengan jelas.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
