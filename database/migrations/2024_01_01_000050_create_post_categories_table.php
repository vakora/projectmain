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
        Schema::create('post_categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->text('description')->nullable();
            $table->string('image', 500)->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes(); 

            // Foreign key constraints
            $table->foreign('parent_id')->references('id')->on('post_categories')->onDelete('set null');

            // Indexes
            $table->index('parent_id');
            $table->index('slug');
            $table->index('is_active');
        });

        // Create indexes separately for better readability
        Schema::table('post_categories', function (Blueprint $table) {
            $table->comment('Post Categories Table - Persian Name: دسته‌بندی مطالب');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_categories');
    }
};
