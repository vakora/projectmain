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
        Schema::create('banner_page', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('banner_id');
            $table->unsignedBigInteger('page_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('banner_id')->references('id')->on('banners')->onDelete('cascade');
            $table->foreign('page_id')->references('id')->on('pages')->onDelete('cascade');

            // Unique constraint
            $table->unique(['banner_id', 'page_id']);

            // Indexes
            $table->index('banner_id');
            $table->index('page_id');
        });

        // Create indexes separately for better readability
        Schema::table('banner_page', function (Blueprint $table) {
            $table->comment('Banner Page Pivot Table - Persian Name: جدول رابطه بنرها و صفحات (محل نمایش)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_page');
    }
};