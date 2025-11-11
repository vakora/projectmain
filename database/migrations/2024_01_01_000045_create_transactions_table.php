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
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('transactionable_type', 100)->nullable();
            $table->unsignedBigInteger('transactionable_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('payment_gateway_id')->nullable();
            $table->string('transaction_number', 100)->unique();
            $table->decimal('amount', 15, 2);
            $table->string('currency', 10)->default('IRR');
            $table->string('status', 50)->default('pending');
            $table->string('payment_method', 50)->nullable();
            $table->jsonb('gateway_response')->nullable();
            $table->string('tracking_code', 100)->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('payment_gateway_id')->references('id')->on('payment_gateways')->onDelete('set null');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');

            // Indexes
            $table->index('user_id');
            $table->index('order_id');
            $table->index('payment_gateway_id');
            $table->index('transaction_number');
            $table->index('status');
            $table->index(['transactionable_type', 'transactionable_id']);
        });

        // Create indexes separately for better readability
        Schema::table('transactions', function (Blueprint $table) {
            $table->comment('Transactions Table - Persian Name: تراکنش‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};