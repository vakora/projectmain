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
        Schema::create('order_returns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('user_id');
            $table->string('return_number', 50)->unique();
            $table->string('reason', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 50)->default('requested');
            $table->decimal('refund_amount', 15, 2)->nullable();
            $table->string('refund_method', 50)->nullable();
            $table->jsonb('images')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('order_id');
            $table->index('user_id');
            $table->index('return_number');
            $table->index('status');
        });

        // Create indexes separately for better readability
        Schema::table('order_returns', function (Blueprint $table) {
            $table->comment('Order Returns Table - Persian Name: مرجوعی‌های سفارشات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_returns');
    }
};