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
        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->string('group', 100)->nullable();
            $table->string('guard_name', 50)->default('web');
            $table->timestamps();

            // Indexes
            $table->index('slug');
            $table->index('group');
        });

        // Create indexes separately for better readability
        Schema::table('permissions', function (Blueprint $table) {
            $table->comment('Permissions Table - Persian Name: دسترسی‌ها');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};