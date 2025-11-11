<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_method_user_group', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('shipping_method_id')->comment('شناسه روش ارسال');
            $table->unsignedBigInteger('user_group_id')->comment('شناسه گروه کاربری');

            // تخفیف ویژه برای این گروه
            $table->decimal('discount_amount', 15, 2)->default(0.00)->comment('مبلغ تخفیف');
            $table->enum('discount_type', ['fixed', 'percentage'])->default('fixed')->comment('نوع تخفیف');

            $table->timestamps();

            // Foreign Keys
            $table->foreign('shipping_method_id', 'fk_smug_method')
                  ->references('id')
                  ->on('shipping_methods')
                  ->onDelete('cascade');

            $table->foreign('user_group_id', 'fk_smug_group')
                  ->references('id')
                  ->on('user_groups')
                  ->onDelete('cascade');

            // Unique Constraint
            $table->unique(['shipping_method_id', 'user_group_id'], 'uq_smug_method_group');

            // Indexes
            $table->index('shipping_method_id', 'idx_smug_method');
            $table->index('user_group_id', 'idx_smug_group');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_method_user_group');
    }
};
