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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('group')->default('general')->after('type');
            $table->string('label')->nullable()->after('group');
            $table->text('description')->nullable()->after('label');
            $table->text('validation')->nullable()->after('description');
            $table->json('options')->nullable()->after('validation');
            $table->boolean('is_public')->default(false)->after('options');
            $table->integer('sort_order')->default(0)->after('is_public');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['group', 'label', 'description', 'validation', 'options', 'is_public', 'sort_order']);
        });
    }
};
