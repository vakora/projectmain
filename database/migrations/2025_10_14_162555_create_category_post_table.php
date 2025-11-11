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
        Schema::create('category_post', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('post_category_id');
            $table->unsignedBigInteger('post_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('post_category_id')
                ->references('id')
                ->on('post_categories')
                ->onDelete('cascade');

            $table->foreign('post_id')
                ->references('id')
                ->on('posts')
                ->onDelete('cascade');

            // Unique constraint to prevent duplicate relationships
            $table->unique(['post_category_id', 'post_id'], 'category_post_unique');

            // Indexes for better query performance
            $table->index('post_category_id');
            $table->index('post_id');
        });

        // Add table comment
        Schema::table('category_post', function (Blueprint $table) {
            $table->comment('Pivot Table - Post Categories and Posts - Persian Name: جدول رابطه مقالات و دسته‌بندی‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_post');
    }
};
