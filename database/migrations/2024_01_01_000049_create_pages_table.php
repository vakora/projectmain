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
        Schema::create('pages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 500);
            $table->string('slug', 500)->unique();
            $table->text('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->unsignedBigInteger('featured_image')->nullable();
            $table->json('galleries', 500)->nullable();
            $table->string('template', 100)->default('default');
            $table->string('status', 50)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('author_id')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();

            // Foreign key constraints
            $table->foreign('author_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('slug');
            $table->index('status');
            $table->index('author_id');
            $table->index('deleted_at');
        });

        // Create indexes separately for better readability
        Schema::table('pages', function (Blueprint $table) {
            $table->comment('Pages Table - Persian Name: صفحات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
