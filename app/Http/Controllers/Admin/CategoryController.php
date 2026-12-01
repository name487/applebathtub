<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    private const UPLOAD_DIRECTORY = 'images/categories';

    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount(['products', 'subcategories'])->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(['is_active' => true, 'sort_order' => (int) Category::max('sort_order') + 1]),
            'menuGroups' => $this->menuGroups(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = new Category($request->safe()->except('upload'));

        if ($request->hasFile('upload')) {
            $category->image = $this->storeImage($request->file('upload'));
        }

        $category->save();

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category created. Add its sub-categories below.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category->load(['subcategories' => fn ($query) => $query->withCount('products')])->loadCount('products'),
            'menuGroups' => $this->menuGroups(),
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->fill($request->safe()->except(['upload', 'slug']));

        if ($request->hasFile('upload')) {
            $this->deleteImage($category->image);
            $category->image = $this->storeImage($request->file('upload'));
        }

        $category->save();

        return back()->with('status', 'Category saved.');
    }

    /**
     * Categories that still have products cannot be deleted; hide them or move the products first.
     */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'This category still has products. Move them to another category or hide the category instead.');
        }

        $this->deleteImage($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }

    /**
     * @return list<string>
     */
    private function menuGroups(): array
    {
        return Category::whereNotNull('menu_group')->distinct()->orderBy('menu_group')->pluck('menu_group')->all();
    }

    private function storeImage(UploadedFile $file): string
    {
        $name = Str::lower(Str::random(12)).'.'.$file->guessExtension();
        $file->move(public_path(self::UPLOAD_DIRECTORY), $name);

        return self::UPLOAD_DIRECTORY.'/'.$name;
    }

    /**
     * Remove an uploaded image. Photos that ship with the site are kept.
     */
    private function deleteImage(?string $path): void
    {
        if ($path !== null && str_starts_with($path, self::UPLOAD_DIRECTORY.'/')) {
            File::delete(public_path($path));
        }
    }
}
