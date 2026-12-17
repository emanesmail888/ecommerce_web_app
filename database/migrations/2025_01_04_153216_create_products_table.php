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
            $table->id();
            $table->string('pro_name');
            $table->string('pro_code');
            $table->integer('pro_price');
            $table->string('image')->nullable();
            $table->text('pro_info');
            $table->integer('stock');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id');
            $table->integer('spl_price')->nullable();
            $table->tinyInteger('new_arrival')->default('0')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete(('cascade'));
            // FK to sub_categories is added in 2026_11_12_000002 (that table is created later).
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
