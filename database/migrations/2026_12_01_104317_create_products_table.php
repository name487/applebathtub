<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->string('id', 80)->primary();
            $table->string('name');
            $table->string('category', 40)->index();
            $table->string('sub', 40)->nullable();
            $table->json('series');
            $table->json('sizes');
            $table->json('images');
            $table->text('description')->nullable();
            $table->json('specs');
            $table->json('tags');
            $table->unsignedTinyInteger('drawing_count')->default(0);
            $table->unsignedInteger('price')->nullable();
            $table->boolean('is_active')->default(true);
            $table->decimal('weight_kg', 8, 2)->default(10);
            $table->unsignedSmallInteger('length_cm')->default(50);
            $table->unsignedSmallInteger('breadth_cm')->default(50);
            $table->unsignedSmallInteger('height_cm')->default(50);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
