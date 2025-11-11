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
        Schema::create('category_product', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_category_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('product_category_id')->references('id')->on('product_categories')->onDelete('cascade');

            // Unique constraint
            $table->unique(['product_id', 'product_category_id']);

            // Indexes
            $table->index('product_id');
            $table->index('product_category_id');
        });

        // Create indexes separately for better readability
        Schema::table('category_product', function (Blueprint $table) {
            $table->comment('Product Category Pivot Table - Persian Name: جدول رابطه محصولات و دسته‌بندی‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};