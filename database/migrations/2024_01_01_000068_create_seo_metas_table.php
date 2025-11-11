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
        Schema::create('seo_metas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('metable_type', 100)->nullable();
            $table->unsignedBigInteger('metable_id')->nullable();
            $table->string('title', 255)->nullable();
            $table->text('description')->nullable();
            $table->jsonb('keywords')->nullable();
            $table->string('og_title', 255)->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image', 500)->nullable();
            $table->string('twitter_title', 255)->nullable();
            $table->text('twitter_description')->nullable();
            $table->string('twitter_image', 500)->nullable();
            $table->jsonb('schema_markup')->nullable();
            $table->string('canonical_url', 500)->nullable();
            $table->boolean('robots_index')->default(true);
            $table->boolean('robots_follow')->default(true);
            $table->timestamps();

            // Indexes
            $table->index(['metable_type', 'metable_id']);
        });

        // Create indexes separately for better readability
        Schema::table('seo_metas', function (Blueprint $table) {
            $table->comment('SEO Meta Table - Persian Name: متا داده‌های سئو');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_metas');
    }
};
