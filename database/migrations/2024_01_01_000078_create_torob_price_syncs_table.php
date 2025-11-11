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
        Schema::create('torob_price_syncs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('torob_price', 15, 2)->nullable();
            $table->decimal('our_price', 15, 2)->nullable();
            $table->decimal('price_difference', 15, 2)->nullable();
            $table->integer('competitor_count')->default(0);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            // Indexes
            $table->index('product_id');
            $table->index('last_synced_at');
        });

        // Create indexes separately for better readability
        Schema::table('torob_price_syncs', function (Blueprint $table) {
            $table->comment('Torob Price Sync Table - Persian Name: همگام‌سازی قیمت ترب');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torob_price_syncs');
    }
};