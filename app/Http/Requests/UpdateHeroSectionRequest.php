<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeroSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'couple_names' => ['required', 'string', 'max:255'],
            'wedding_date' => ['required', 'date'],
            'banner_image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
