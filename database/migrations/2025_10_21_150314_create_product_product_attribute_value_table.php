<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_product_attribute_value', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->foreignId('product_attribute_value_id')
                ->constrained('product_attribute_values')
                ->cascadeOnDelete();
            $table->string('sku_suffix')->nullable();
            $table->decimal('price_adjustment', 15, 2)->default(0.00);
            $table->integer('stock_quantity')->default(0);
            $table->timestamps();

            // Indexes
            $table->index('product_id');
            $table->index('product_attribute_value_id');

            // Unique constraint
            $table->unique(['product_id', 'product_attribute_value_id'], 'product_attr_value_unique');
        });

        Schema::table('product_product_attribute_value', function (Blueprint $table) {
            $table->comment('Product-Attribute Values Pivot Table - Persian Name: جدول رابطه محصول و ویژگی‌ها');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_product_attribute_value');
    }
};
