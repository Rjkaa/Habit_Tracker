<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHabitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'frequency' => 'required|in:daily,weekly',
            'days_of_week' => 'nullable|array|max:7',
            'days_of_week.*' => 'integer|between:1,7',
            'target_streak' => 'required|integer|min:1|max:365',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ];
    }

    public function messages(): array
    {
        return [
            'color.regex' => 'Color must be a valid hex (e.g. #3B82F6).',
        ];
    }
}

