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
        Schema::create('post_category_post', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('post_category_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
            $table->foreign('post_category_id')->references('id')->on('post_categories')->onDelete('cascade');

            // Unique constraint
            $table->unique(['post_id', 'post_category_id']);

            // Indexes
            $table->index('post_id');
            $table->index('post_category_id');
        });

        // Create indexes separately for better readability
        Schema::table('post_category_post', function (Blueprint $table) {
            $table->comment('Post Category Pivot Table - Persian Name: جدول رابطه مطالب و دسته‌بندی‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_category_post');
    }
};