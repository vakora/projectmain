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
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('name', 500);
            $table->string('slug', 500)->unique();
            $table->string('sku', 100)->unique()->nullable();
            $table->string('product_type', 50)->default('simple');
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 50)->default('draft');
            $table->string('featured_image', 500)->nullable();
            $table->decimal('low_stock_threshold', 15, 2)->nullable();

            $table->unsignedBigInteger('price')->default(0)->comment('قیمت فروش عادی (ریال)');
            $table->unsignedBigInteger('sale_price')->nullable()->default(0)->comment('قیمت تخفیف‌خورده (ریال)');
            $table->unsignedBigInteger('installment_price')->nullable()->comment('قیمت اقساطی (ریال)');
            $table->unsignedBigInteger('cost_price')->nullable()->comment('قیمت تمام شده (ریال)');

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_new')->default(false);
            $table->integer('preparation_time')->default(0);
            $table->integer('min_order_quantity')->default(1);
            $table->integer('max_order_quantity')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->text('ai_comment_summary')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('sales_count')->default(0);
            $table->decimal('rating_average', 3, 2)->default(0.00);
            $table->integer('rating_count')->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->timestamp('date_on_sale_from')->nullable();
            $table->timestamp('date_on_sale_to')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();

            // Foreign key constraints
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('vendor_id');
            $table->index('brand_id');
            $table->index('slug');
            $table->index('sku');
            $table->index('status');
            $table->index('stock_quantity');
            $table->index('deleted_at');
        });

        // Create indexes separately for better readability
        Schema::table('products', function (Blueprint $table) {
            $table->comment('Products Table - Persian Name: محصولات');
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
