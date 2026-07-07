<?php

namespace App\Http\Requests\Platform;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric'],
            'billing_interval' => ['required', 'integer'],
            'interval_unit' => ['required', 'string', 'max:50'],
            'gym_limit' => ['nullable', 'integer'],
            'member_limit' => ['nullable', 'integer'],
            'trainer_limit' => ['nullable', 'integer'],
            'features' => ['nullable', 'array'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
