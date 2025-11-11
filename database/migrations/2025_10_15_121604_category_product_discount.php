<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. تخفیف ↔ دسته‌بندی
        Schema::create('category_product_discount', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_discount_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_discount_id', 'product_category_id'], 'discount_category_unique');
        });

        // 2. تخفیف ↔ تگ
        Schema::create('product_discount_product_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_discount_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_tag_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_discount_id', 'product_tag_id']);
        });

        // 3. تخفیف ↔ محصول خاص
        Schema::create('product_product_discount', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_discount_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_discount_id', 'product_id']);
        });

        // 4. تخفیف ↔ کاربر خاص
        Schema::create('product_discount_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_discount_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_discount_id', 'user_id']);
        });

        // 5. تخفیف ↔ درگاه پرداخت
        Schema::create('payment_gateway_product_discount', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_discount_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_gateway_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_discount_id', 'payment_gateway_id'], 'discount_gateway_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_product_discount');
        Schema::dropIfExists('product_discount_user');
        Schema::dropIfExists('product_product_discount');
        Schema::dropIfExists('product_discount_product_tag');
        Schema::dropIfExists('category_product_discount');
    }
};
