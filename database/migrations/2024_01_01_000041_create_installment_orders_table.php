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
        Schema::create('installment_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('installment_plan_id');
            $table->unsignedBigInteger('installment_credit_id');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('down_payment', 15, 2);
            $table->decimal('installment_amount', 15, 2);
            $table->decimal('total_interest', 15, 2)->default(0.00);
            $table->decimal('total_payable', 15, 2);
            $table->integer('number_of_installments');
            $table->integer('paid_installments')->default(0);
            $table->decimal('remaining_amount', 15, 2)->nullable();
            $table->string('status', 50)->default('active');
            $table->decimal('early_settlement_discount_applied', 15, 2)->default(0.00);
            $table->decimal('total_late_fees', 15, 2)->default(0.00);
            $table->string('hamkaran_sync_status', 50)->default('pending');
            $table->string('hamkaran_reference_id', 100)->nullable();
            $table->jsonb('documents')->nullable();
            $table->boolean('terms_accepted')->default(false);
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('installment_plan_id')->references('id')->on('installment_plans')->onDelete('restrict');
            $table->foreign('installment_credit_id')->references('id')->on('installment_credits')->onDelete('restrict');

            // Indexes
            $table->index('order_id');
            $table->index('user_id');
            $table->index('installment_plan_id');
            $table->index('installment_credit_id');
            $table->index('status');
            $table->index('hamkaran_sync_status');
        });

        // Create indexes separately for better readability
        Schema::table('installment_orders', function (Blueprint $table) {
            $table->comment('Installment Orders Table - Persian Name: سفارشات اقساطی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_orders');
    }
};