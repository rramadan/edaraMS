<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Populate slugs for existing shops
        DB::table('shops')->whereNull('slug')->get()->each(function ($shop) {
            $baseSlug = Str::slug($shop->name);
            if (empty($baseSlug)) {
                $slug = 'shop-' . $shop->id;
            } else {
                $slug = $baseSlug;
                $counter = 1;
                while (DB::table('shops')->where('slug', $slug)->where('id', '!=', $shop->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
            }
            DB::table('shops')->where('id', $shop->id)->update([
                'slug' => $slug
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally, you can set slugs back to null, but since it's a data migration, it's not necessary
    }
};
