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
        Schema::create('factors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id');
            $table->string('factor_number', 100)->unique();
            $table->string('factor_type', 50)->default('regular');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('paid_amount', 15, 2)->default(0.00);
            $table->decimal('remaining_amount', 15, 2)->default(0.00);
            $table->string('status', 50)->default('pending');
            $table->timestamp('issue_date')->nullable();
            $table->timestamp('due_date')->nullable();
            $table->string('hamkaran_sync_status', 50)->default('pending');
            $table->string('hamkaran_reference_id', 100)->nullable();
            $table->string('hamkaran_factor_id', 100)->nullable();
            $table->jsonb('documents')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

            // Indexes
            $table->index('order_id');
            $table->index('factor_number');
            $table->index('factor_type');
            $table->index('status');
            $table->index('issue_date');
            $table->index('hamkaran_sync_status');
        });

        // Create indexes separately for better readability
        Schema::table('factors', function (Blueprint $table) {
            $table->comment('Factors Table - Persian Name: فاکتورها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factors');
    }
};