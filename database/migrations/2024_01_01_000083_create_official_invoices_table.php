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
        Schema::create('official_invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoice_number', 100)->unique();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('user_id');
            $table->date('issue_date');
            $table->date('due_date')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->decimal('tax_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->string('tax_id_number', 50)->nullable();
            $table->string('economic_code', 50)->nullable();
            $table->string('invoice_type', 50)->nullable();
            $table->string('accounting_sync_status', 50)->default('pending');
            $table->string('hamkaran_invoice_id', 100)->nullable();
            $table->string('pdf_path', 500)->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('restrict');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');

            // Indexes
            $table->index('invoice_number');
            $table->index('order_id');
            $table->index('user_id');
            $table->index('issue_date');
            $table->index('accounting_sync_status');
        });

        // Create indexes separately for better readability
        Schema::table('official_invoices', function (Blueprint $table) {
            $table->comment('Official Invoices Table - Persian Name: فاکتورهای رسمی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('official_invoices');
    }
};