<!DOCTYPE html>
<html>
<head>
    <title>Habit Reminder</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; line-height: 1.6; color: #24313d; background: #f4efe7; margin: 0; padding: 24px; }
        .shell { max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 18px 50px rgba(15, 23, 42, 0.12); }
        .header { background: linear-gradient(135deg, #1f3f37, #295d4f); color: white; padding: 40px 32px; }
        .content { padding: 32px; background: #fffdf9; }
        .card { background: #f7f2ea; border-radius: 18px; padding: 18px 20px; margin-top: 14px; }
        .name { font-size: 16px; font-weight: 700; color: #1f2937; margin: 0 0 4px; }
        .meta { font-size: 13px; color: #667085; margin: 0; }
        .btn { display: inline-block; margin-top: 24px; background: #b86f52; color: white; padding: 14px 24px; border-radius: 14px; text-decoration: none; font-weight: 700; }
        .muted { color: #667085; font-size: 14px; }
    </style>
</head>
<body>
    <div class="shell">
        <div class="header">
            <p style="margin: 0; opacity: 0.75; letter-spacing: 0.24em; font-size: 11px; font-weight: 700; text-transform: uppercase;">HabitTrack Reminder</p>
            <h1 style="margin: 16px 0 0; font-size: 32px; line-height: 1.2;">You still have {{ $habits->count() }} habit{{ $habits->count() > 1 ? 's' : '' }} to check in today.</h1>
        </div>

        <div class="content">
            <p>Hello {{ $user->name }},</p>
            <p>Your day is still in progress. These habits are due today and have not been filled in yet:</p>

            @foreach ($habits as $habit)
                <div class="card">
                    <p class="name">{{ $habit->name }}</p>
                    <p class="meta">
                        {{ ucfirst($habit->frequency) }} habit
                        • target streak {{ $habit->target_streak }} days
                        • current streak {{ $habit->current_streak }} days
                    </p>
                </div>
            @endforeach

            <a href="{{ route('habits.index') }}" class="btn">Open Habit List</a>

            <p class="muted" style="margin-top: 24px;">
                If all your habits are already filled in, no reminder will be sent the next time this schedule runs.
            </p>
        </div>
    </div>
</body>
</html>
