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
        Schema::create('user_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->string('type', 50)->nullable();
            $table->boolean('installment_enabled')->default(false);
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->jsonb('settings')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('type');
        });

        // Create indexes separately for better readability
        Schema::table('user_groups', function (Blueprint $table) {
            $table->comment('User Groups Table - Persian Name: گروه‌های کاربری');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_groups');
    }
};