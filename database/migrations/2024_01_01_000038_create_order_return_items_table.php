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
        Schema::create('order_return_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_return_id');
            $table->unsignedBigInteger('order_item_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->string('reason', 255)->nullable();
            $table->string('condition', 50)->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_return_id')->references('id')->on('order_returns')->onDelete('cascade');
            $table->foreign('order_item_id')->references('id')->on('order_items')->onDelete('restrict');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('restrict');

            // Indexes
            $table->index('order_return_id');
            $table->index('order_item_id');
            $table->index('product_id');
        });

        // Create indexes separately for better readability
        Schema::table('order_return_items', function (Blueprint $table) {
            $table->comment('Order Return Items Table - Persian Name: آیتم‌های مرجوعی');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_return_items');
    }
};