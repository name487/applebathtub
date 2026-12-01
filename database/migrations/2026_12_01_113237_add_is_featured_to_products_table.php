<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Products ticked as featured appear in the Featured Products tabs on the home page.
     * The products the home page showed before are ticked here.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('is_active');
        });

        DB::table('products')->whereIn('id', [
            'merritta-ii', 'joy-iii', 'aston', 'belmonte', 'anya', 'vella', 'tero-i', 'zenith',
            'asbt-6001', 'asbt-6003-g', 'asbt-6009', 'asbt-6016', 'nano', 'morena', 'asbt-6005', 'asbt-6021',
            'allegra', 'ameo-iii', 'arcelor', 'ovino', 'allura', 'silo', 'mellisa', 'glassia',
            'kilo-sauna-cabin', 'milo-steam-and-sauna-cabin', 'vello-sauna-heater', 'vello-nx-tower-heater',
        ])->update(['is_featured' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });
    }
};
