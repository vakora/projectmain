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
        Schema::create('installment_plans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->integer('duration_months');
            $table->decimal('down_payment_percentage', 5, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->string('interest_calculation_type', 50)->default('monthly');
            $table->decimal('late_fee_percentage', 5, 2)->nullable();
            $table->string('late_fee_calculation_type', 50)->default('daily');
            $table->decimal('min_purchase_amount', 15, 2)->nullable();
            $table->decimal('max_purchase_amount', 15, 2)->nullable();
            $table->decimal('early_settlement_discount', 5, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->text('terms_and_conditions')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('is_active');
        });

        // Create indexes separately for better readability
        Schema::table('installment_plans', function (Blueprint $table) {
            $table->comment('Installment Plans Table - Persian Name: طرح‌های اقساطی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_plans');
    }
};