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
        Schema::create('hamkaran_syncs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('sync_type', 100);
            $table->string('status', 50)->default('pending');
            $table->jsonb('data')->nullable();
            $table->jsonb('response')->nullable();
            $table->text('error_message')->nullable();
            $table->integer('synced_records')->default(0);
            $table->integer('failed_records')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('sync_type');
            $table->index('status');
        });

        // Create indexes separately for better readability
        Schema::table('hamkaran_syncs', function (Blueprint $table) {
            $table->comment('Hamkaran Sync Table - Persian Name: همگام‌سازی با همکاران');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hamkaran_syncs');
    }
};