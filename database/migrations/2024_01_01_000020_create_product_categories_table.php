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
        Schema::create('product_categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->text('description')->nullable();
            $table->string('image', 500)->nullable();
            $table->string('icon', 255)->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes(); // Add this line
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('parent_id')->references('id')->on('product_categories')->onDelete('set null');

            // Indexes
            $table->index('parent_id');
            $table->index('slug');
            $table->index('is_active');
        });

        // Create indexes separately for better readability
        Schema::table('product_categories', function (Blueprint $table) {
            $table->comment('Product Categories Table - Persian Name: دسته‌بندی محصولات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
