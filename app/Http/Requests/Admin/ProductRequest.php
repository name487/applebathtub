<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_featured' => $this->boolean('is_featured'),
            'id' => $this->isMethod('post') ? Str::slug((string) ($this->input('id') ?: $this->input('name'))) : null,
            'series' => array_values(array_filter((array) $this->input('series', []))),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $categories = Category::options();

        return [
            'id' => $this->isMethod('post') ? ['required', 'string', 'max:80', Rule::unique('products', 'id')] : ['nullable'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(array_keys($categories))],
            'sub' => ['nullable', 'string', Rule::in([
                (string) $this->input('category'),
                ...array_keys($categories[$this->input('category')]['subs'] ?? []),
            ])],
            'series' => ['array'],
            'series.*' => [Rule::in(array_keys($categories['bathtubs']['subs'] ?? []))],
            'price' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:5000'],
            'length_cm' => ['required', 'integer', 'min:1', 'max:1000'],
            'breadth_cm' => ['required', 'integer', 'min:1', 'max:1000'],
            'height_cm' => ['required', 'integer', 'min:1', 'max:1000'],
            'sizes' => ['nullable', 'json'],
            'specs' => ['nullable', 'string', 'max:10000'],
            'tags' => ['nullable', 'string', 'max:300'],
            'images' => ['nullable', 'string', 'max:5000'],
            'drawing_count' => ['required', 'integer', 'min:0', 'max:20'],
            'uploads' => ['array', 'max:10'],
            'uploads.*' => ['image', 'mimes:webp,jpg,jpeg,png', 'max:4096'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $sizes = json_decode((string) $this->input('sizes'), true);

                if (filled($this->input('sizes')) && (! is_array($sizes) || ! array_is_list($sizes) || collect($sizes)->contains(fn ($size) => ! is_array($size) || ! isset($size['mm'])))) {
                    $validator->errors()->add('sizes', 'Sizes must be a JSON list such as [{"mm": "1500 x 800", "ft": "5\' x 2.5\'", "h": "450 / 600 mm"}].');
                }
            },
        ];
    }

    /**
     * Product attributes ready to save.
     *
     * @return array<string, mixed>
     */
    public function productData(): array
    {
        $data = $this->safe()->except(['uploads', 'id', 'sizes', 'specs', 'tags', 'images']);
        $data['sizes'] = json_decode((string) $this->input('sizes') ?: '[]', true);
        $data['tags'] = collect(explode(',', (string) $this->input('tags')))->map(fn ($tag) => trim($tag))->filter()->values()->all();
        $data['images'] = collect(preg_split('/\R/', (string) $this->input('images')))->map(fn ($path) => trim($path))->filter()->values()->all();
        $data['specs'] = collect(preg_split('/\R/', (string) $this->input('specs')))
            ->map(fn ($line) => array_map('trim', explode(':', $line, 2)))
            ->filter(fn ($pair) => count($pair) === 2 && $pair[0] !== '')
            ->mapWithKeys(fn ($pair) => [$pair[0] => $pair[1]])
            ->all();

        return $data;
    }
}
