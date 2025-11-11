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
        Schema::create('post_post_tag', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('post_tag_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
            $table->foreign('post_tag_id')->references('id')->on('post_tags')->onDelete('cascade');

            // Unique constraint
            $table->unique(['post_id', 'post_tag_id']);

            // Indexes
            $table->index('post_id');
            $table->index('post_tag_id');
        });

        // Create indexes separately for better readability
        Schema::table('post_post_tag', function (Blueprint $table) {
            $table->comment('Post Tag Pivot Table - Persian Name: جدول رابطه مطالب و برچسب‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_post_tag');
    }
};