<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('admin.products.index', [
            'products' => Product::query()
                ->when($request->filled('category'), fn ($query) => $query->where('category', $request->query('category')))
                ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
                ->when($search !== '', fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")))
                ->orderBy('sort_order')
                ->paginate(30)
                ->withQueryString(),
            'categories' => Category::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'is_active' => true, 'weight_kg' => 10, 'length_cm' => 50, 'breadth_cm' => 50, 'height_cm' => 50,
                'drawing_count' => 0, 'series' => [], 'sizes' => [], 'images' => [], 'specs' => [], 'tags' => [],
            ]),
            'categories' => Category::options(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = new Product($request->productData());
        $product->id = $request->validated('id');
        $product->sort_order = (int) Product::max('sort_order') + 1;
        $product->images = [...$product->images, ...$this->storeUploads($request->file('uploads', []), $product->id)];
        $product->save();

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::options(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->fill($request->productData());
        $product->images = [...$product->images, ...$this->storeUploads($request->file('uploads', []), $product->id)];
        $product->save();

        return back()->with('status', 'Product saved.');
    }

    /**
     * Products that were ordered are hidden instead of deleted, so order history stays intact.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('admin.products.index')->with('status', 'Product has orders, so it was hidden from the shop instead of deleted.');
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    /**
     * Save uploaded photos next to the existing catalogue images in public/images/products.
     *
     * @param  array<int, UploadedFile>  $files
     * @return list<string>
     */
    private function storeUploads(array $files, string $productId): array
    {
        return collect($files)->map(function (UploadedFile $file) use ($productId): string {
            $name = $productId.'-'.Str::lower(Str::random(6)).'.'.$file->guessExtension();
            $file->move(public_path('images/products'), $name);

            return 'images/products/'.$name;
        })->values()->all();
    }
}
