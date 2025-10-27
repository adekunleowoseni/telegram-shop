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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->string('version');
            $table->text('description')->nullable();
            $table->string('author')->nullable();
            $table->string('author_email')->nullable();
            $table->string('author_url')->nullable();
            $table->enum('status', ['active', 'inactive', 'error'])->default('inactive');
            $table->json('dependencies')->nullable(); // Store module dependencies as JSON
            $table->string('module_path')->nullable(); // Path to module directory
            $table->json('settings')->nullable(); // Store module settings as JSON
            $table->boolean('has_migrations')->default(false);
            $table->boolean('has_seeds')->default(false);
            $table->timestamp('installed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
