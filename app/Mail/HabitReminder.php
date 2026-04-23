<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HabitReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Collection $habits
    )
    {
    }

    public function envelope(): Envelope
    {
        $count = $this->habits->count();

        return new Envelope(
            subject: $count === 1
                ? 'Reminder: 1 habit still needs your check-in'
                : "Reminder: {$count} habits still need your check-in",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.habit-reminder',
            with: [
                'user' => $this->user,
                'habits' => $this->habits,
            ]
        );
    }
}

