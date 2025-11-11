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
        Schema::create('product_label_product', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('product_label_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('product_label_id')->references('id')->on('product_labels')->onDelete('cascade');

            // Unique constraint
            $table->unique(['product_id', 'product_label_id']);

            // Indexes
            $table->index('product_id');
            $table->index('product_label_id');
        });

        // Create indexes separately for better readability
        Schema::table('product_label_product', function (Blueprint $table) {
            $table->comment('Product Label Pivot Table - Persian Name: جدول رابطه محصولات و برچسب‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_label_product');
    }
};