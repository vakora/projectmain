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
        Schema::create('knowledge_bases', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 500);
            $table->string('slug', 500)->unique();
            $table->text('content')->nullable();
            $table->string('category', 100)->nullable();
            $table->string('target_audience', 50)->default('all');
            $table->integer('order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->integer('views_count')->default(0);
            $table->integer('helpful_count')->default(0);
            $table->integer('not_helpful_count')->default(0);
            $table->timestamps();

            // Indexes
            $table->index('slug');
            $table->index('category');
            $table->index('target_audience');
            $table->index('is_published');
            $table->index('views_count');
        });

        // Create indexes separately for better readability
        Schema::table('knowledge_bases', function (Blueprint $table) {
            $table->comment('Knowledge Base Table - Persian Name: پایگاه دانش');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_bases');
    }
};