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
        Schema::create('installment_negotiations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('installment_order_id');
            $table->unsignedBigInteger('user_id');
            $table->string('request_type', 50);
            $table->string('current_status', 255)->nullable();
            $table->jsonb('requested_terms')->nullable();
            $table->text('reason')->nullable();
            $table->string('status', 50)->default('pending');
            $table->text('admin_response')->nullable();
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('installment_order_id')->references('id')->on('installment_orders')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('handled_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('installment_order_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('request_type');
            $table->index('handled_by');
        });

        // Create indexes separately for better readability
        Schema::table('installment_negotiations', function (Blueprint $table) {
            $table->comment('Installment Negotiations Table - Persian Name: مذاکرات اقساطی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installment_negotiations');
    }
};