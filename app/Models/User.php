<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function habits()
    {
        return $this->hasMany(Habit::class);
    }

    public function habitEntries()
    {
        return $this->hasMany(HabitEntry::class);
    }

    public function journals()
    {
        return $this->hasMany(Journal::class);
    }

    public function streakStats()
    {
        return $this->getStreakStatsAttribute();
    }

    public function getStreakStatsAttribute()
    {
        return Habit::where('user_id', $this->id)
            ->with(['entries' => function ($query) {
                $query->latest('date')->limit(100); // enough for streak calc
            }])
            ->get()
            ->pluck('current_streak', 'name');
    }
}
