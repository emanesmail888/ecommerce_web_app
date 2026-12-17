<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'pro_code' => ['required', 'string', 'max:100', Rule::unique('products', 'pro_code')->ignore($this->route('product'))],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);
    }
}
