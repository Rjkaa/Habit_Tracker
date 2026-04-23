<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $data = $this->getHomeData();
        $user = $data['user'];
        $totalHabits = $data['totalHabits'];
        $todayWins = $data['todayWins'];
        $streakData = $data['streakData'];
        $habits = $user->habits;
        
        $hasUnloggedTodayHabits = Habit::dueToday()
            ->where('user_id', auth()->id())
            ->whereDoesntHave('entries', function ($query) {
                $query->today();
            })
            ->exists();

        return view('home', compact('user', 'totalHabits', 'todayWins', 'streakData', 'habits', 'hasUnloggedTodayHabits'));
    }

    public function home(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }

    private function getHomeData(): array
    {
        $user = auth()->user()->load(['habits' => fn($q) => $q->withCount('entries')->limit(5)]);
        $totalHabits = $user->habits->count();
        $todayWins = $user->habitEntries()->today()->where('status', 'completed')->count();
        $streakData = collect($user->streakStats ?? []);

        return compact('user', 'totalHabits', 'todayWins', 'streakData');
    }
}
