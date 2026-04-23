<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use App\Http\Requests\StoreHabitRequest;
use App\Models\HabitEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HabitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $today = now()->dayOfWeekIso;

        $habits = Habit::where('user_id', auth()->id())
            ->withCount(['entries as today_done' => fn($q) => $q->today()->where('status', 'completed')])
            ->with('entries')
            ->latest()
            ->get()
            ->sortByDesc(function ($habit) use ($today) {
                if ($habit->frequency === 'daily') {
                    return true;
                }

                return in_array($today, $habit->days_of_week ?? []);
            })
            ->values();

        return view('habits.index', compact('habits'));
    }

    public function create(): View
    {
        return view('habits.create');
    }

    public function store(StoreHabitRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['days_of_week'] ??= [];

        auth()->user()->habits()->create($validated);

        return redirect()->route('habits.index')->with('success', 'New habit added!');
    }

    public function edit(Habit $habit): View
    {
        Gate::authorize('update', $habit);

        return view('habits.edit', compact('habit'));
    }

    public function update(StoreHabitRequest $request, Habit $habit): RedirectResponse
    {
        Gate::authorize('update', $habit);

        $validated = $request->validated();
        $validated['days_of_week'] ??= [];

        $habit->update($validated);

        return redirect()->route('habits.show', $habit)->with('success', 'Habit updated.');
    }

    public function show(Habit $habit): View
    {
        Gate::authorize('view', $habit);

        $habit->load(['entries' => fn($q) => $q->recent()]);
        $todayEntry = $habit->entries()->today()->first();
        $entries = $habit->entries->take(30);
        $streak = $habit->current_streak;
        $chartData = $this->chartData($habit);

        return view('habits.show', compact('habit', 'entries', 'streak', 'chartData', 'todayEntry'));
    }

    public function destroy(Habit $habit): RedirectResponse
    {
        Gate::authorize('delete', $habit);

        $habit->delete();

        return redirect()->route('habits.index')->with('success', 'Habit deleted.');
    }

    public function log(\Illuminate\Http\Request $request, Habit $habit): JsonResponse
    {
        Gate::authorize('log', $habit);

        $validated = $request->validate([
            'date' => 'required|date',
            'status' => 'required|in:completed,missed',
            'notes' => 'nullable|string|max:1000',
        ]);

        $entry = HabitEntry::updateOrCreate(
            ['habit_id' => $habit->id, 'date' => $validated['date']],
            $validated + ['user_id' => auth()->user()->id]
        );

        return response()->json(['success' => true]);
    }

    private function chartData(Habit $habit): array
    {
        $days = 21;
        $dateRange = collect()->range($days - 1, 0)->map(fn ($i) => now()->subDays($i));
        $entries = $habit->entries()
            ->whereDate('date', '>=', now()->subDays($days - 1)->toDateString())
            ->get()
            ->keyBy(fn ($entry) => $entry->date->format('Y-m-d'));

        $items = $dateRange->map(function ($date) use ($entries, $habit) {
            $formattedDate = $date->format('Y-m-d');
            $entry = $entries->get($formattedDate);
            $isScheduled = $habit->frequency === 'daily'
                || in_array($date->dayOfWeekIso, $habit->days_of_week ?? []);
            $localizedDate = $date->copy()->locale('id');

            return [
                'date' => $formattedDate,
                'short_label' => $localizedDate->translatedFormat('d M'),
                'day_label' => $localizedDate->translatedFormat('D'),
                'full_label' => $localizedDate->translatedFormat('d F Y'),
                'status' => $entry?->status,
                'is_scheduled' => $isScheduled,
            ];
        });

        $scheduledCount = $items->where('is_scheduled', true)->count();
        $completedCount = $items->where('status', 'completed')->count();
        $missedCount = $items->where('status', 'missed')->count();
        $pendingCount = $items->where('is_scheduled', true)->where('status', null)->count();

        return [
            'items' => $items->values()->all(),
            'summary' => [
                'scheduled' => $scheduledCount,
                'completed' => $completedCount,
                'missed' => $missedCount,
                'pending' => $pendingCount,
                'completion_rate' => $scheduledCount > 0
                    ? (int) round(($completedCount / $scheduledCount) * 100)
                    : 0,
            ],
        ];
    }
}
