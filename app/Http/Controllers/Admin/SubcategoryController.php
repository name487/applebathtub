<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubcategoryController extends Controller
{
    public function store(Request $request, Category $category): RedirectResponse
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);

        $validated = $request->validateWithBag('subcategory', [
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:40', Rule::unique('subcategories', 'slug'), Rule::notIn([$category->slug])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $category->subcategories()->create([
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? (int) $category->subcategories()->max('sort_order') + 1,
        ]);

        return back()->with('status', 'Sub-category added.');
    }

    /**
     * Rename or reorder. The slug stays the same because products refer to it.
     */
    public function update(Request $request, Subcategory $subcategory): RedirectResponse
    {
        $subcategory->update($request->validateWithBag('subcategory', [
            'name' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]));

        return back()->with('status', 'Sub-category saved.');
    }

    public function destroy(Subcategory $subcategory): RedirectResponse
    {
        if ($subcategory->products()->exists()) {
            return back()->with('error', 'This sub-category still has products. Move them first.');
        }

        $subcategory->delete();

        return back()->with('status', 'Sub-category deleted.');
    }
}
