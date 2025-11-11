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
        Schema::create('installment_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('installment_order_id');
            $table->integer('payment_number');
            $table->date('due_date');
            $table->decimal('amount', 15, 2);
            $table->decimal('late_fee', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2);
            $table->decimal('paid_amount', 15, 2)->default(0.00);
            $table->timestamp('payment_date')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_status', 50)->default('pending');
            $table->string('cheque_number', 100)->nullable();
            $table->string('cheque_status', 50)->nullable();
            $table->integer('days_overdue')->default(0);
            $table->string('hamkaran_receipt_id', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('installment_order_id')->references('id')->on('installment_orders')->onDelete('cascade');

            // Indexes
            $table->index('installment_order_id');
            $table->index('due_date');
            $table->index('payment_status');
            $table->index('payment_date');
        });

        // Create indexes separately for better readability
        Schema::table('installment_payments', function (Blueprint $table) {
            $table->comment('Installment Payments Table - Persian Name: پرداخت‌های اقساطی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_payments');
    }
};