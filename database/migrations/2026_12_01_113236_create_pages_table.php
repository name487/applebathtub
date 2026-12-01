<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. The site's existing page text is added so nothing changes until it is edited.
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('title', 120);
            $table->string('meta_title', 160);
            $table->string('meta_description', 300)->nullable();
            $table->longText('body');
            $table->timestamps();
        });

        $now = now();

        foreach (json_decode(file_get_contents(database_path('data/pages.json')), true) as $page) {
            DB::table('pages')->insert([...$page, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
