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
        Schema::create('sitemaps', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('url', 500);
            $table->string('type', 100)->nullable();
            $table->decimal('priority', 2, 1)->default(0.5);
            $table->string('change_frequency', 50)->default('weekly');
            $table->timestamp('last_modified')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('url');
            $table->index('type');
        });

        // Create indexes separately for better readability
        Schema::table('sitemaps', function (Blueprint $table) {
            $table->comment('Sitemaps Table - Persian Name: نقشه‌های سایت');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sitemaps');
    }
};