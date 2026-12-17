<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'pro_name' => 'required|string|max:255',
            'pro_name_ar' => 'nullable|string|max:255',
            'pro_code' => 'required|string|max:100|unique:products,pro_code',
            'pro_price' => 'required|integer|min:0',
            'spl_price' => 'nullable|integer|min:0|lte:pro_price',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'pro_info' => 'required|string',
            'pro_info_ar' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'new_arrival' => 'nullable|boolean',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ];
    }
}
