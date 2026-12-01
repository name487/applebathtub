<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * The slug is only set when a category is created; products refer to it, so it never changes.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'menu_group' => trim((string) $this->input('menu_group')) ?: null,
            'slug' => $this->isMethod('post') ? Str::slug((string) ($this->input('slug') ?: $this->input('name'))) : null,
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
            'slug' => $this->isMethod('post') ? ['required', 'string', 'max:40', Rule::unique('categories', 'slug')] : ['nullable'],
            'name' => ['required', 'string', 'max:80'],
            'menu_group' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
            'upload' => ['nullable', 'image', 'mimes:webp,jpg,jpeg,png', 'max:4096'],
        ];
    }
}
