<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. The categories the site launched with are added here so the menu
     * keeps working on existing installs without re-seeding.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name', 80);
            $table->string('image')->nullable();
            $table->string('menu_group', 40)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 40)->unique();
            $table->string('name', 80);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        $categories = [
            ['bathtubs', 'Bathtubs', 'images/banners/classic.webp', null, [
                'j-series' => 'J Series Whirlpool', 'jx-series' => 'JX Series Waterfall', 'classic-series' => 'Classic Freestanding',
                'cascade-series' => 'Cascade Series', 'star-series' => 'Star Series',
            ]],
            ['spas', 'Spas', 'images/banners/spa.webp', null, ['hot-tubs' => 'Massage Spas & Hot Tubs', 'swim-spas' => 'Swim Spas & Large Spas']],
            ['steam-rooms', 'Steam Rooms', 'images/banners/steam.webp', 'Steam & Sauna', ['steam-cabins' => 'Steam Cabins', 'shower-enclosures' => 'Shower Enclosures']],
            ['sauna', 'Sauna', 'images/banners/sauna.webp', 'Steam & Sauna', ['sauna-cabins' => 'Sauna Cabins', 'sauna-heaters' => 'Sauna Heaters']],
            ['steam-generators', 'Steam Generators', 'images/banners/wellness.webp', 'Steam & Sauna', []],
            ['chilled-showers', 'Chilled Showers', 'images/banners/chill.webp', 'Steam & Sauna', []],
        ];

        foreach ($categories as $position => [$slug, $name, $image, $group, $subs]) {
            $categoryId = DB::table('categories')->insertGetId([
                'slug' => $slug, 'name' => $name, 'image' => $image, 'menu_group' => $group,
                'sort_order' => $position + 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);

            $subPosition = 0;
            foreach ($subs as $subSlug => $subName) {
                DB::table('subcategories')->insert([
                    'category_id' => $categoryId, 'slug' => $subSlug, 'name' => $subName,
                    'sort_order' => ++$subPosition, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subcategories');
        Schema::dropIfExists('categories');
    }
};
