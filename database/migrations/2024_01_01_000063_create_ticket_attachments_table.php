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
        Schema::create('ticket_attachments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ticket_message_id');
            $table->string('file_path', 500);
            $table->string('file_name', 255);
            $table->string('file_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('ticket_message_id')->references('id')->on('ticket_messages')->onDelete('cascade');

            // Indexes
            $table->index('ticket_message_id');
        });

        // Create indexes separately for better readability
        Schema::table('ticket_attachments', function (Blueprint $table) {
            $table->comment('Ticket Attachments Table - Persian Name: پیوست‌های تیکت‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_attachments');
    }
};