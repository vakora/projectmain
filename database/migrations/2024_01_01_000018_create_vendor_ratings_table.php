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
        Schema::create('vendor_ratings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('shipping_rating')->checkBetween([1, 5]);
            $table->integer('sales_rating')->checkBetween([1, 5]);
            $table->decimal('overall_rating', 3, 2)->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('vendor_id');
            $table->index('user_id');
            $table->index('order_id');
        });

        // Create indexes separately for better readability
        Schema::table('vendor_ratings', function (Blueprint $table) {
            $table->comment('Vendor Ratings Table - Persian Name: امتیازات فروشنده‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_ratings');
    }
};