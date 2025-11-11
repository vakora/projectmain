<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_discounts', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->text('description')->nullable();

            // Discount Type & Value
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 15, 2);
            $table->decimal('max_discount_amount', 15, 2)->nullable()
                ->comment('حداکثر مبلغ تخفیف (برای درصدی)');

            // Conditions
            $table->decimal('min_cart_amount', 15, 2)->nullable()
                ->comment('حداقل مبلغ سبد خرید');
            $table->integer('min_quantity')->nullable()
                ->comment('حداقل تعداد محصول');
            $table->integer('max_usage_per_user')->nullable()
                ->comment('حداکثر استفاده هر کاربر');
            $table->integer('max_usage_total')->nullable()
                ->comment('حداکثر استفاده کل');
            $table->integer('current_usage')->default(0)
                ->comment('تعداد استفاده شده');

            // Date Range
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();

            // User Group (Optional - اگر فقط یک گروه خاص)
            $table->foreignId('user_group_id')
                ->nullable()
                ->constrained('user_groups')
                ->nullOnDelete();

            // Status & Priority
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(0)
                ->comment('اولویت اعمال تخفیف');
            $table->boolean('stackable')->default(false)
                ->comment('قابل ترکیب با سایر تخفیف‌ها');

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('code');
            $table->index('is_active');
            $table->index(['start_date', 'end_date']);
            $table->index('user_group_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_discounts');
    }
};
