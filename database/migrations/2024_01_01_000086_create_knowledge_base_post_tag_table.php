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
        Schema::create('knowledge_base_post_tag', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('knowledge_base_id');
            $table->unsignedBigInteger('post_tag_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('knowledge_base_id')->references('id')->on('knowledge_bases')->onDelete('cascade');
            $table->foreign('post_tag_id')->references('id')->on('post_tags')->onDelete('cascade');

            // Unique constraint
            $table->unique(['knowledge_base_id', 'post_tag_id']);

            // Indexes
            $table->index('knowledge_base_id');
            $table->index('post_tag_id');
        });

        // Create indexes separately for better readability
        Schema::table('knowledge_base_post_tag', function (Blueprint $table) {
            $table->comment('Knowledge Base Tag Pivot Table - Persian Name: جدول رابطه پایگاه دانش و برچسب‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_base_post_tag');
    }
};