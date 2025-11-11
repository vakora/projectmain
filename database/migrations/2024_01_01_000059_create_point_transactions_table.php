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
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('customer_club_score_id');
            $table->integer('points');
            $table->string('transaction_type', 50);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type', 100)->nullable();
            $table->text('description')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('customer_club_score_id')->references('id')->on('customer_club_scores')->onDelete('cascade');

            // Indexes
            $table->index('customer_club_score_id');
            $table->index(['reference_type', 'reference_id']);
        });

        // Create indexes separately for better readability
        Schema::table('point_transactions', function (Blueprint $table) {
            $table->comment('Point Transactions Table - Persian Name: تراکنش‌های امتیازات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};