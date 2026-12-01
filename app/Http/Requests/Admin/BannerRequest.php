<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'label' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'text' => ['nullable', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:40'],
            'link' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/[^\s]+|\/?[^:\s]*)$/i'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
            'upload' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:webp,jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'link.regex' => 'The link must be a page on this site (e.g. products?cat=spas) or a full https:// address.',
            'upload.required' => 'Please choose an image for the banner.',
        ];
    }
}
