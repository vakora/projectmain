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
        Schema::create('tickets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ticket_number', 50)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('department', 100)->nullable();
            $table->string('subject', 500);
            $table->string('priority', 50)->default('medium');
            $table->string('status', 50)->default('open');
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
            $table->foreign('closed_by')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('ticket_number');
            $table->index('user_id');
            $table->index('vendor_id');
            $table->index('status');
            $table->index('assigned_to');
            $table->index('department');
            $table->index('priority');
        });

        // Create indexes separately for better readability
        Schema::table('tickets', function (Blueprint $table) {
            $table->comment('Tickets Table - Persian Name: تیکت‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};