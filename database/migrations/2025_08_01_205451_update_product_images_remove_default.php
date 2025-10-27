<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update products that have the default image path to have null images
        DB::table('products')
            ->where('images', '["/images/products/default.jpg"]')
            ->update(['images' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to default image path if needed
        DB::table('products')
            ->whereNull('images')
            ->update(['images' => '["/images/products/default.jpg"]']);
    }
};
