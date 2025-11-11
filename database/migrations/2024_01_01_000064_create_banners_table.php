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
        Schema::create('banners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 255);
            $table->string('image_desktop', 500)->nullable();
            $table->string('image_mobile', 500)->nullable();
            $table->string('link_url', 500)->nullable();
            $table->string('link_text', 255)->nullable();
            $table->string('position', 100)->nullable();
            $table->integer('order')->default(0);
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('target_blank')->default(false);
            $table->timestamps();

            // Indexes
            $table->index('position');
            $table->index('is_active');
        });

        // Create indexes separately for better readability
        Schema::table('banners', function (Blueprint $table) {
            $table->comment('Banners Table - Persian Name: بنرها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};