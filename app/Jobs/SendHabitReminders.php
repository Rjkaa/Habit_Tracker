<?php

namespace App\Jobs;

use App\Mail\HabitReminder;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendHabitReminders implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        User::query()
            ->with(['habits' => function ($query) {
                $query->dueToday()
                    ->whereDoesntHave('entries', function ($entryQuery) {
                        $entryQuery->today();
                    })
                    ->orderBy('name');
            }])
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $pendingHabits = $user->habits;

                    if ($pendingHabits->isEmpty()) {
                        Log::info("No reminder sent for {$user->email}; all due habits are already logged.");
                        continue;
                    }

                    Mail::to($user->email)->send(new HabitReminder($user, $pendingHabits));

                    Log::info("Habit reminder sent to {$user->email} for {$pendingHabits->count()} pending habits.");
                }
            });
    }
}
