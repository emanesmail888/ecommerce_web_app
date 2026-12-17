<?php

namespace App\Http\Requests;

use App\Services\Payment\PaymentFactory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Checkout form: shipping address + chosen payment method. */
class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'fullName' => 'required|string|max:255',
            'pinCode' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'payment_type' => ['required', Rule::in(app(PaymentFactory::class)->keys())],
        ];
    }
}
