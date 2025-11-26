<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        return $user && ($user->isAdmin() || $user->isUser());
    }

    public function rules(): array
    {
        return [
            'image_path' => ['required', 'image', 'max:2048'],
        ];
    }
}
