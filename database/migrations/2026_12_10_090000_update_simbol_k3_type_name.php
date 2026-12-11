<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('types')
            ->where('id', 10)
            ->update([
                'name_id' => 'Simbol / Sign K3 Spesialis',
                'name_en' => 'Specialist K3 Symbols / Signs',
            ]);

        Cache::forget('navbar:product_types_id');
        Cache::forget('navbar:product_types_en');
        Cache::forget('katalog_cache_version');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('types')
            ->where('id', 10)
            ->update([
                'name_id' => 'Simbol K3 Spesialis',
                'name_en' => 'Specialist K3 Symbols',
            ]);

        Cache::forget('navbar:product_types_id');
        Cache::forget('navbar:product_types_en');
        Cache::forget('katalog_cache_version');
    }
};
