<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Add the original home page slides. Does nothing once banners exist, so edits made
     * in the admin panel are never overwritten.
     */
    public function run(): void
    {
        if (Banner::exists()) {
            return;
        }

        $slides = [
            ['Cascade Series', 'The Purest Form of Bathing Luxury', 'Sunken and panelled hydrotherapy bathtubs with waterfall, chroma and air massage.', 'products?cat=bathtubs&sub=cascade-series', 'images/banners/hero-1.webp'],
            ['JX Series', 'Waterfall Whirlpool Bathtubs', 'Five massage packages, from JX1 Basic to JX5 Diamond.', 'products?cat=bathtubs&sub=jx-series', 'images/banners/hero-4.webp'],
            ['Hydrotherapy', 'A Spa Experience at Home', 'Whirlpool systems designed to relax your body and mind.', 'products?cat=bathtubs', 'images/banners/hero-3.webp'],
            ['Made to Measure', 'Sunken Bathtubs for Signature Spaces', 'Design your own personalised hydromassage.', 'products?cat=bathtubs&sub=cascade-series', 'images/banners/hero-2.webp'],
        ];

        foreach ($slides as $position => [$label, $title, $text, $link, $image]) {
            Banner::create([
                'label' => $label,
                'title' => $title,
                'text' => $text,
                'button_text' => 'Shop Now',
                'link' => $link,
                'image' => $image,
                'sort_order' => $position + 1,
                'is_active' => true,
            ]);
        }
    }
}
