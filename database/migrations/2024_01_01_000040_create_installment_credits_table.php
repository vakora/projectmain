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
        Schema::create('installment_credits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('total_credit_limit', 15, 2)->default(0.00);
            $table->decimal('used_credit', 15, 2)->default(0.00);
            $table->decimal('available_credit', 15, 2)->default(0.00);
            $table->string('credit_status', 50)->default('active');
            $table->string('national_code', 10)->nullable();
            $table->string('verification_code', 100)->nullable();
            $table->string('verification_status', 50)->default('pending');
            $table->timestamp('verification_date')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->jsonb('documents')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');

            // Unique constraint
            $table->unique('user_id');

            // Indexes
            $table->index('credit_status');
            $table->index('verification_status');
        });

        // Create indexes separately for better readability
        Schema::table('installment_credits', function (Blueprint $table) {
            $table->comment('Installment Credits Table - Persian Name: اعتبار اقساطی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_credits');
    }
};