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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id');
            $table->string('sku', 100)->unique();
            $table->string('name', 255)->nullable();


            // ✅ Pricing (stored as integers)
            $table->unsignedBigInteger('price')->default(0)->comment('قیمت فروش عادی (تومان)');
            $table->unsignedBigInteger('sale_price')->nullable()->default(0)->comment('قیمت تخفیف‌خورده (تومان)');
            $table->unsignedBigInteger('installment_price')->nullable()->comment('قیمت اقساطی (تومان)');
            $table->unsignedBigInteger('cost_price')->nullable()->comment('قیمت تمام شده (تومان)');
            // ✅ Sale date management
            $table->timestamp('date_on_sale_from')->nullable()->comment('شروع تخفیف');
            $table->timestamp('date_on_sale_to')->nullable()->comment('پایان تخفیف');


            $table->integer('stock_quantity')->default(0);
            $table->integer('low_stock_threshold')->default(5);
            $table->string('image', 500)->nullable();
            $table->jsonb('attribute_values')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('status', 50)->default('active');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            // Indexes
            $table->index('product_id');
            $table->index('sku');
            $table->index('status');
        });

        // Create indexes separately for better readability
        Schema::table('product_variants', function (Blueprint $table) {
            $table->comment('Product Variants Table - Persian Name: تنوع‌های محصولات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
