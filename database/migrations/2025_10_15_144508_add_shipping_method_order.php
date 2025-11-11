<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // اضافه کردن فیلد روش ارسال
            $table->unsignedBigInteger('shipping_method_id')->nullable()->after('user_id')->comment('شناسه روش ارسال');

            // اضافه کردن فیلدهای ارسال
            $table->decimal('shipping_cost', 15, 2)->default(0.00)->after('shipping_method_id')->comment('هزینه ارسال');
            $table->decimal('shipping_tax', 15, 2)->default(0.00)->after('shipping_cost')->comment('مالیات ارسال');
            $table->date('expected_delivery_date')->nullable()->after('shipping_tax')->comment('تاریخ تحویل پیش‌بینی شده');
            $table->string('tracking_code', 100)->nullable()->after('expected_delivery_date')->comment('کد رهگیری مرسوله');

            // Foreign Key
            $table->foreign('shipping_method_id', 'fk_orders_shipping_method')
                  ->references('id')
                  ->on('shipping_methods')
                  ->onDelete('set null');

            // Index
            $table->index('shipping_method_id', 'idx_orders_shipping_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign('fk_orders_shipping_method');
            $table->dropIndex('idx_orders_shipping_method');
            $table->dropColumn([
                'shipping_method_id',
                'shipping_cost',
                'shipping_tax',
                'expected_delivery_date',
                'tracking_code'
            ]);
        });
    }
};
