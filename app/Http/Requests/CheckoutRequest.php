<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * The cart is kept in the browser and posted as JSON in the "cart" field.
     */
    protected function prepareForValidation(): void
    {
        $cart = json_decode((string) $this->input('cart'), true);

        $this->merge([
            'cart_items' => is_array($cart) ? array_values($cart) : [],
            'needs_installation' => $this->boolean('needs_installation'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'company' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9 \-]{10,16}$/'],
            'email' => ['required', 'email', 'max:100'],
            'address' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:60'],
            'state' => ['required', 'string', 'max:60'],
            'pincode' => ['required', 'digits:6'],
            'gstin' => ['nullable', 'alpha_num', 'size:15'],
            'needs_installation' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:600'],
            'terms' => ['accepted'],
            'cart_items' => ['required', 'array', 'min:1', 'max:50'],
            'cart_items.*.id' => ['required', 'string', 'max:80'],
            'cart_items.*.qty' => ['required', 'integer', 'min:1', 'max:999'],
            'cart_items.*.options' => ['nullable', 'string', 'max:300'],
            'cart_items.*.sel' => ['nullable', 'array'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cart_items.required' => 'Your cart is empty.',
            'cart_items.*' => 'Your cart could not be read. Please review it and try again.',
            'phone.regex' => 'Enter a valid phone number.',
            'terms.accepted' => 'Please accept the terms and conditions.',
        ];
    }

    /**
     * Billing and delivery details for the order.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return $this->safe()->only([
            'name', 'company', 'phone', 'email', 'address', 'city', 'state', 'pincode', 'gstin', 'needs_installation', 'notes',
        ]);
    }
}
