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
        Schema::create('voip_calls', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('support_user_id');
            $table->unsignedBigInteger('customer_user_id')->nullable();
            $table->string('call_direction', 50)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->integer('duration')->default(0);
            $table->string('call_status', 50)->nullable();
            $table->string('recording_url', 500)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('support_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('customer_user_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('support_user_id');
            $table->index('customer_user_id');
            $table->index('call_status');
            $table->index('call_direction');
            $table->index('started_at');
        });

        // Create indexes separately for better readability
        Schema::table('voip_calls', function (Blueprint $table) {
            $table->comment('VoIP Calls Table - Persian Name: تماس‌های VoIP');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voip_calls');
    }
};