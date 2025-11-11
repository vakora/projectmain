<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_category_shipping_method', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_category_id')->comment('شناسه دسته‌بندی محصول');
            $table->unsignedBigInteger('shipping_method_id')->comment('شناسه روش ارسال');

            // قیمت ویژه برای این دسته‌بندی
            $table->decimal('price_adjustment', 15, 2)->default(0.00)->comment('تعدیل قیمت برای این دسته‌بندی');
            $table->enum('adjustment_type', ['fixed', 'percentage'])->default('fixed')->comment('نوع تعدیل');

            $table->timestamps();

            // Foreign Keys
            $table->foreign('product_category_id', 'fk_pcsm_category')
                  ->references('id')
                  ->on('product_categories')
                  ->onDelete('cascade');

            $table->foreign('shipping_method_id', 'fk_pcsm_method')
                  ->references('id')
                  ->on('shipping_methods')
                  ->onDelete('cascade');

            // Unique Constraint
            $table->unique(['product_category_id', 'shipping_method_id'], 'uq_pcsm_category_method');

            // Indexes
            $table->index('product_category_id', 'idx_pcsm_category');
            $table->index('shipping_method_id', 'idx_pcsm_method');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('product_category_shipping_method');
    }
};
