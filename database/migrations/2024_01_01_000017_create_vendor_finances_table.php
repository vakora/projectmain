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
        Schema::create('vendor_finances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vendor_id');
            $table->string('transaction_type', 50);
            $table->decimal('amount', 15, 2);
            $table->decimal('balance', 15, 2);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 50)->default('pending');
            $table->timestamp('settlement_date')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');

            // Indexes
            $table->index('vendor_id');
            $table->index('transaction_type');
            $table->index(['reference_type', 'reference_id']);
        });

        // Create indexes separately for better readability
        Schema::table('vendor_finances', function (Blueprint $table) {
            $table->comment('Vendor Finances Table - Persian Name: مالی فروشنده‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_finances');
    }
};