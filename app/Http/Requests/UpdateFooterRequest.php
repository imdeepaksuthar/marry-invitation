<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFooterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'couple_names' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'city' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ];
    }
}
