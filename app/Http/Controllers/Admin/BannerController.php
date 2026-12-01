<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Slides in the hero slider at the top of the home page.
 */
class BannerController extends Controller
{
    private const UPLOAD_DIRECTORY = 'images/banners/uploads';

    public function index(): View
    {
        return view('admin.banners.index', [
            'banners' => Banner::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.form', [
            'banner' => new Banner([
                'button_text' => 'Shop Now',
                'is_active' => true,
                'sort_order' => (int) Banner::max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $banner = new Banner($request->safe()->except('upload'));
        $banner->image = $this->storeImage($request->file('upload'));
        $banner->save();

        return redirect()->route('admin.banners.index')->with('status', 'Banner added to the home page.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', ['banner' => $banner]);
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $banner->fill($request->safe()->except('upload'));

        if ($request->hasFile('upload')) {
            $this->deleteImage($banner->image);
            $banner->image = $this->storeImage($request->file('upload'));
        }

        $banner->save();

        return redirect()->route('admin.banners.index')->with('status', 'Banner saved.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->deleteImage($banner->image);
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('status', 'Banner deleted.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $name = Str::lower(Str::random(12)).'.'.$file->guessExtension();
        $file->move(public_path(self::UPLOAD_DIRECTORY), $name);

        return self::UPLOAD_DIRECTORY.'/'.$name;
    }

    /**
     * Remove an uploaded image. The original banner photos that ship with the site are kept.
     */
    private function deleteImage(string $path): void
    {
        if (str_starts_with($path, self::UPLOAD_DIRECTORY.'/')) {
            File::delete(public_path($path));
        }
    }
}
