<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_upsells', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('upsell_product_id');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Foreign keys
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('upsell_product_id')->references('id')->on('products')->onDelete('cascade');

            // Unique constraint
            $table->unique(['product_id', 'upsell_product_id']);

            // Indexes
            $table->index('product_id');
            $table->index('upsell_product_id');
            $table->index('sort_order');
        });

        Schema::table('product_upsells', function (Blueprint $table) {
            $table->comment('Product Upsells Pivot Table - Persian Name: جدول ارتباط محصولات پیشنهادی ارتقاء');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_upsells');
    }
};
