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
        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('group', 100);
            $table->string('key', 255);
            $table->json('value')->nullable();
            $table->string('type', 50)->default('text');
            $table->boolean('is_public')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();

            // Unique constraint
            $table->unique(['group', 'key']);

            // Indexes
            $table->index('group');
            $table->index('is_public');
        });

        // Create indexes separately for better readability
        Schema::table('settings', function (Blueprint $table) {
            $table->comment('Settings Table - Persian Name: تنظیمات');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
