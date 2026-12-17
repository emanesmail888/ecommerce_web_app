<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'spl_price' => 'nullable|integer|min:0',
        ];
    }
}
