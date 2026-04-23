<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'frequency',
        'days_of_week',
        'target_streak',
        'color',
    ];

    protected $casts = [
        'days_of_week' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(HabitEntry::class);
    }

    public function scopeDueToday($query)
    {
        $today = today()->dayOfWeekIso;
        return $query->where(function ($q) use ($today) {
            $q->where('frequency', 'daily')
              ->orWhere(function ($subQ) use ($today) {
                  $subQ->where('frequency', 'weekly')
                       ->whereJsonContains('days_of_week', (int)$today);
              });
        });
    }

    public function getCurrentStreakAttribute()
    {
        $streak = 0;
        $date = today();

        while ($streak < $this->target_streak) {
            $entry = $this->entries()->where('date', $date)->first();
            if (!$entry || $entry->status !== 'completed') {
                break;
            }
            $streak++;
            $date->subDay();
        }

        return $streak;
    }

    public function getIsOverdueAttribute()
    {
        return !$this->entries()->whereDate('date', now()->toDateString())->exists();
    }
}

