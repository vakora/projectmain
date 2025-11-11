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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255)->comment('نام درگاه پرداخت');
            $table->string('provider', 100)->comment('شناسه سرویس پرداخت (مثل: zarinpal, digipay)');
            $table->jsonb('config')->nullable()->comment('تنظیمات اختصاصی این درگاه (merchant_id, api_key و...)');
            $table->boolean('is_active')->default(true)->comment('وضعیت فعال/غیرفعال');
            $table->boolean('is_default')->default(false)->comment('درگاه پیش‌فرض برای پرداخت آنلاین');
            $table->boolean('is_installment')->default(false)->comment('درگاه اقساطی');
            $table->string('logo', 500)->nullable()->comment('لوگوی درگاه');
            $table->text('description')->nullable()->comment('توضیحات درگاه');
            $table->integer('sort_order')->default(0)->comment('ترتیب نمایش');
            $table->timestamps();

            // Indexes
            $table->index('provider');
            $table->index('is_active');
            $table->index('is_default');
            $table->index('sort_order');
        });

        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->comment('Payment Gateways Table - جدول درگاه‌های پرداخت');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
