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
        Schema::table('users', function (Blueprint $table) {
            // Business profile fields
            $table->string('business_name')->nullable()->after('currency');
            $table->string('business_email')->nullable()->after('business_name');
            $table->string('business_phone')->nullable()->after('business_email');
            $table->text('business_address')->nullable()->after('business_phone');
            $table->string('business_website')->nullable()->after('business_address');
            $table->text('business_description')->nullable()->after('business_website');
            $table->string('tax_id')->nullable()->after('business_description');
            $table->string('business_license')->nullable()->after('tax_id');
            $table->string('contact_person')->nullable()->after('business_license');
            $table->string('contact_phone')->nullable()->after('contact_person');
            $table->string('contact_email')->nullable()->after('contact_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'business_name',
                'business_email',
                'business_phone',
                'business_address',
                'business_website',
                'business_description',
                'tax_id',
                'business_license',
                'contact_person',
                'contact_phone',
                'contact_email',
            ]);
        });
    }
};
