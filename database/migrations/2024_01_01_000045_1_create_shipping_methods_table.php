<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->bigIncrements('id');

            // اطلاعات اصلی
            $table->string('name', 255)->comment('نام روش ارسال');
            $table->text('description')->nullable()->comment('توضیحات');

            // نوع روش ارسال
            $table->enum('type', [
                'post_private',      // پست خصوصی
                'post_company',      // شرکت پست
                'courier_intracity', // پیک درون شهری
                'express',           // پست پیشتاز
                'vendor',            // ارسال توسط فروشنده
                'pickup'             // تحویل حضوری
            ])->comment('نوع روش ارسال');

            // نوع منطقه
            $table->enum('zone_type', [
                'intracity',         // درون شهری
                'intercity',         // بین شهری
                'both'               // هر دو
            ])->default('both')->comment('نوع منطقه ارسال');

            // قیمت‌گذاری
            $table->decimal('base_price', 15, 2)->default(0.00)->comment('قیمت پایه');
            $table->decimal('price_per_kg', 15, 2)->default(0.00)->comment('قیمت به ازای هر کیلوگرم');
            $table->decimal('price_per_km', 15, 2)->default(0.00)->comment('قیمت به ازای هر کیلومتر (برای درون شهری)');
            $table->decimal('free_shipping_threshold', 15, 2)->nullable()->comment('آستانه ارسال رایگان');

            // مالیات
            $table->boolean('has_tax')->default(false)->comment('آیا مشمول مالیات است؟');
            $table->string('tax_setting_key', 100)->nullable()->comment('کلید تنظیمات مالیات از جدول settings');

            // محدودیت‌های فیزیکی
            $table->integer('max_weight')->nullable()->comment('حداکثر وزن (گرم)');
            $table->integer('max_length')->nullable()->comment('حداکثر طول (سانتی‌متر)');
            $table->integer('max_width')->nullable()->comment('حداکثر عرض (سانتی‌متر)');
            $table->integer('max_height')->nullable()->comment('حداکثر ارتفاع (سانتی‌متر)');

            // زمان تحویل
            $table->integer('estimated_delivery_days_min')->nullable()->comment('حداقل روز تحویل');
            $table->integer('estimated_delivery_days_max')->nullable()->comment('حداکثر روز تحویل');
            $table->json('available_delivery_dates')->nullable()->comment('تاریخ‌های قابل انتخاب برای ارسال');

            // حامل و پیگیری
            $table->string('carrier', 100)->nullable()->comment('نام حامل: post, tipax, chapar, mahex, custom');
            $table->string('tracking_url', 500)->nullable()->comment('آدرس پیگیری مرسوله');

            // تنظیمات و وضعیت
            $table->boolean('is_active')->default(true)->comment('فعال/غیرفعال');
            $table->boolean('requires_address')->default(true)->comment('نیاز به آدرس دارد؟');
            $table->boolean('requires_phone')->default(true)->comment('نیاز به شماره تماس دارد؟');
            $table->integer('order')->default(0)->comment('ترتیب نمایش');
            $table->json('settings')->nullable()->comment('تنظیمات اضافی JSON');

            $table->jsonb('location_coverage')->nullable()->after('tracking_url');
            $table->jsonb('user_groups_config')->nullable()->after('location_coverage');
            $table->jsonb('category_config')->nullable()->after('user_groups_config');

            // Add indexes for better performance on JSONB queries
            $table->index([DB::raw('(location_coverage)')], 'idx_shipping_methods_location_coverage');
            $table->index([DB::raw('(user_groups_config)')], 'idx_shipping_methods_user_groups_config');
            $table->index([DB::raw('(category_config)')], 'idx_shipping_methods_category_config');

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('type', 'idx_sm_type');
            $table->index('zone_type', 'idx_sm_zone_type');
            $table->index('is_active', 'idx_sm_is_active');
            $table->index('carrier', 'idx_sm_carrier');
            $table->index('order', 'idx_sm_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_methods');
    }
};
