@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl space-y-8">
    <section class="section-card p-6 sm:p-7">
        <p class="pill-label">Edit habit</p>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900">Refine this routine</h1>
        <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">Update the name, schedule, or color so this habit still fits how you actually want to live.</p>
    </section>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('habits.destroy', $habit) }}" onsubmit="return confirm('Delete this habit? This will also remove its history.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center rounded-[1.1rem] bg-[#b86f52] px-5 py-3 font-semibold text-white transition hover:bg-[#a56146]">
                Delete habit
            </button>
        </form>
        <p class="text-sm leading-7 text-slate-500">Changes are saved only after you press <span class="font-semibold text-slate-900">Save changes</span>.</p>
    </div>

    <form method="POST" action="{{ route('habits.update', $habit) }}" class="section-card p-6 sm:p-7">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Habit name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $habit->name) }}" required class="field-input">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" class="field-input">{{ old('description', $habit->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label for="frequency" class="mb-2 block text-sm font-semibold text-slate-700">Frequency</label>
                    <select id="frequency" name="frequency" class="field-input">
                        <option value="daily" {{ old('frequency', $habit->frequency) === 'daily' ? 'selected' : '' }}>Daily</option>
                        <option value="weekly" {{ old('frequency', $habit->frequency) === 'weekly' ? 'selected' : '' }}>Weekly</option>
                    </select>
                </div>

                <div>
                    <label for="target_streak" class="mb-2 block text-sm font-semibold text-slate-700">Target streak</label>
                    <input id="target_streak" type="number" name="target_streak" min="1" max="365" value="{{ old('target_streak', $habit->target_streak) }}" class="field-input">
                    @error('target_streak')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div id="days-wrapper" class="rounded-[1.5rem] bg-[#f7f2ea] p-5 transition {{ old('frequency', $habit->frequency) === 'weekly' ? '' : 'opacity-60' }}">
                <p class="text-sm font-semibold text-slate-700">Days of week</p>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $index => $day)
                        <label class="flex items-center gap-3 rounded-[1rem] border border-white/70 bg-white/80 px-4 py-3 text-sm text-slate-700">
                            <input type="checkbox" name="days_of_week[]" value="{{ $index + 1 }}" {{ in_array($index + 1, old('days_of_week', $habit->days_of_week ?? [])) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-[#295d4f] focus:ring-[#295d4f]">
                            <span>{{ $day }}</span>
                        </label>
                    @endforeach
                </div>
                @error('days_of_week')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 lg:grid-cols-[220px_1fr] lg:items-end">
                <div>
                    <label for="color" class="mb-2 block text-sm font-semibold text-slate-700">Color</label>
                    <input id="color" type="color" name="color" value="{{ old('color', $habit->color) }}" class="h-14 w-full cursor-pointer rounded-[1rem] border border-slate-300 bg-white p-1">
                    @error('color')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="color-preview" class="overflow-hidden rounded-[1.6rem] p-5 text-white shadow-[0_20px_55px_-28px_rgba(15,23,42,0.35)]" style="background-color: {{ old('color', $habit->color) }}">
                    <p class="text-xs font-extrabold uppercase tracking-[0.28em] text-white/75">Preview</p>
                    <p class="mt-3 text-2xl font-extrabold">Updated habit card</p>
                    <p class="mt-2 max-w-md text-sm leading-7 text-white/80">Use a color that's recognizable quickly when you're scanning your list.</p>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-3 border-t border-slate-200/70 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('habits.show', $habit) }}" class="btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn-primary">
                Save changes
            </button>
        </div>
    </form>
</div>

<script>
    const frequencyField = document.getElementById('frequency');
    const daysWrapper = document.getElementById('days-wrapper');
    const colorField = document.getElementById('color');
    const colorPreview = document.getElementById('color-preview');

    function syncDaysState() {
        if (!frequencyField || !daysWrapper) return;
        const isWeekly = frequencyField.value === 'weekly';
        daysWrapper.classList.toggle('opacity-60', !isWeekly);
        daysWrapper.querySelectorAll('input[type=checkbox]').forEach(input => {
            input.disabled = !isWeekly;
        });
    }

    function syncColorPreview() {
        if (!colorField || !colorPreview) return;
        colorPreview.style.backgroundColor = colorField.value;
    }

    frequencyField?.addEventListener('change', syncDaysState);
    colorField?.addEventListener('input', syncColorPreview);

    syncDaysState();
    syncColorPreview();
</script>
@endsection
