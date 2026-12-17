<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** A chat message needs text, an image, or both. */
class ChatMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => 'nullable|required_without:image|string|max:2000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ];
    }
}
