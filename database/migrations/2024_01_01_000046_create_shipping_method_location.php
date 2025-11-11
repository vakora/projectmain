<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_method_location', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('shipping_method_id')->comment('شناسه روش ارسال');
            $table->unsignedBigInteger('province_id')->nullable()->comment('شناسه استان');
            $table->unsignedBigInteger('city_id')->nullable()->comment('شناسه شهر');

            // تنظیمات قیمت برای این منطقه
            $table->decimal('price_adjustment', 15, 2)->default(0.00)->comment('تعدیل قیمت برای این منطقه');
            $table->enum('adjustment_type', ['fixed', 'percentage'])->default('fixed')->comment('نوع تعدیل: مبلغ ثابت یا درصد');

            // زمان تحویل برای این منطقه
            $table->integer('delivery_days_adjustment')->default(0)->comment('تعدیل روزهای تحویل');

            // وضعیت
            $table->boolean('is_available')->default(true)->comment('در این منطقه فعال است؟');

            $table->timestamps();

            // Foreign Keys
            $table->foreign('shipping_method_id', 'fk_sml_shipping_method')
                  ->references('id')
                  ->on('shipping_methods')
                  ->onDelete('cascade');

            $table->foreign('province_id', 'fk_sml_province')
                  ->references('id')
                  ->on('provinces')
                  ->onDelete('cascade');

            $table->foreign('city_id', 'fk_sml_city')
                  ->references('id')
                  ->on('cities')
                  ->onDelete('cascade');

            // Unique Constraint
            $table->unique(['shipping_method_id', 'province_id', 'city_id'], 'uq_sml_method_location');

            // Indexes
            $table->index('shipping_method_id', 'idx_sml_method');
            $table->index('province_id', 'idx_sml_province');
            $table->index('city_id', 'idx_sml_city');
            $table->index('is_available', 'idx_sml_is_available');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_method_location');
    }
};
