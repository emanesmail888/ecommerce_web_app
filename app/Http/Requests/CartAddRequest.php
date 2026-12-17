<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartAddRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'qty' => 'nullable|integer|min:1|max:50',
            'size' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:30',
        ];
    }
}
