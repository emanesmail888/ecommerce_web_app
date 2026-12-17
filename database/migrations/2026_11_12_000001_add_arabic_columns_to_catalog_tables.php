<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds optional Arabic translations for catalog content.
 * When an Arabic value is empty the English value is shown instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
        });

        Schema::table('sub_categories', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('name');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('pro_name_ar')->nullable()->after('pro_name');
            $table->text('pro_info_ar')->nullable()->after('pro_info');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['pro_name_ar', 'pro_info_ar']);
        });
        Schema::table('sub_categories', function (Blueprint $table) {
            $table->dropColumn('name_ar');
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_ar');
        });
    }
};
