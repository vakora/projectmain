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
        Schema::create('proforma_invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoice_number', 100)->unique();
            $table->unsignedBigInteger('user_id');
            $table->string('status', 50)->default('draft');
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->decimal('tax_amount', 15, 2)->default(0.00);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->timestamp('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('converted_order_id')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('converted_order_id')->references('id')->on('orders')->onDelete('set null');

            // Indexes
            $table->index('invoice_number');
            $table->index('user_id');
            $table->index('status');
            $table->index('converted_order_id');
        });

        // Create indexes separately for better readability
        Schema::table('proforma_invoices', function (Blueprint $table) {
            $table->comment('Proforma Invoices Table - Persian Name: پیش‌فاکتورها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proforma_invoices');
    }
};